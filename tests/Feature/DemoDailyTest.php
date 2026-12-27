<?php

use App\Models\Booking;
use App\Models\Movie;
use App\Models\PointTransaction;
use App\Models\SeatLayout;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Agent\OccupancyService;
use App\Services\Agent\PeriodResolver;
use App\Services\SeatService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    // Sama dengan DemoSeederTest, karena keduanya berbagi baris dari seedDemo()
    $this->travelTo(now()->setDate(2026, 12, 25)->setTime(12, 0));
});

/** @return array<string, int> */
function demoDailyCounts(): array
{
    return collect(['users', 'movies', 'showtimes', 'bookings', 'tickets', 'booking_products', 'point_transactions'])
        ->mapWithKeys(fn (string $table) => [$table => DB::table($table)->count()])
        ->all();
}

/** Tiket lunas per ID jadwal. */
function demoDailySold(): array
{
    return DB::table('tickets')->join('bookings', 'bookings.id', '=', 'tickets.booking_id')
        ->where('bookings.status', 'paid')
        ->groupBy('bookings.showtime_id')
        ->selectRaw('bookings.showtime_id, count(*) as sold')
        ->pluck('sold', 'showtime_id')->all();
}

test('daily command adds the missing day and new sales without deleting anything', function () {
    seedDemo();
    $before = demoDailyCounts();
    $showtimes = Showtime::pluck('price', 'id')->all();
    $bookings = Booking::pluck('total_amount', 'id')->all();
    $soldBefore = demoDailySold();
    $this->travelTo(now()->addDay()->setTime(0, 10));

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    $new = Showtime::whereNotIn('id', array_keys($showtimes))->get();
    expect($new)->toHaveCount(11)
        ->and($new->map(fn ($show) => substr($show->show_date, 0, 10))->unique()->all())->toBe(['2027-01-09'])
        ->and(array_intersect_key(Showtime::pluck('price', 'id')->all(), $showtimes))->toBe($showtimes)
        ->and(array_intersect_key(Booking::pluck('total_amount', 'id')->all(), $bookings))->toBe($bookings)
        ->and(demoDailyCounts()['users'])->toBe($before['users'])
        ->and(demoDailyCounts()['movies'])->toBe($before['movies']);

    // Penjualan bertambah di jadwal lama yang makin dekat, dan tidak ada yang berkurang
    $soldAfter = demoDailySold();
    expect(collect($soldBefore)->every(fn ($sold, $id) => $soldAfter[$id] >= $sold))->toBeTrue()
        ->and(array_sum(array_intersect_key($soldAfter, $soldBefore)))->toBeGreaterThan(array_sum($soldBefore));

    // Semua transaksi baru terjadi dalam 24 jam terakhir atau sebelum filmnya mulai, tidak di masa depan
    $sales = Booking::whereNotIn('id', array_keys($bookings))->with('showtime')->get();
    expect($sales)->not->toBeEmpty()
        ->and($sales->every(fn ($sale) => $sale->created_at->lte(now()) && $sale->created_at->gte(now()->subDays(2))))->toBeTrue()
        ->and($sales->every(fn ($sale) => $sale->created_at->lt(substr($sale->showtime->show_date, 0, 10).' '.$sale->showtime->start_time)))->toBeTrue();
});

test('running the daily command again on the same day changes nothing', function () {
    seedDemo();
    $this->travelTo(now()->addDay()->setTime(0, 10));
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();
    $counts = demoDailyCounts();
    $points = User::pluck('point_balance', 'id')->all();

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect(demoDailyCounts())->toBe($counts)
        ->and(User::pluck('point_balance', 'id')->all())->toBe($points);
});

test('running it right after the seeder adds nothing', function () {
    seedDemo();
    $counts = demoDailyCounts();

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect(demoDailyCounts())->toBe($counts);
});

test('missed days are filled in one run and the agent still finds quiet slots', function (int $days) {
    seedDemo();
    $this->travelTo(now()->addDays($days)->setTime(0, 10));

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    $perDay = Showtime::pluck('show_date')->map(fn ($date) => substr($date, 0, 10))->countBy();
    expect($perDay)->toHaveCount(43 + $days)
        ->and($perDay->unique()->values()->all())->toBe([11]);

    $report = app(OccupancyService::class)->report(app(PeriodResolver::class)->resolve(PeriodResolver::NEXT_WEEK), 30);
    $groups = $report->showtimes->countBy(fn ($show) => $show->group ?? 'ramai');
    expect($report->showtimes)->toHaveCount(77)
        ->and($groups)->toHaveKeys(['A', 'B', 'C', 'ramai'])
        ->and($report->showtimes->every(fn ($show) => $show->historyCount >= 12))->toBeTrue();
})->with(['5 hari' => 5, 'sampai 19 Januari' => 25]);

test('no seat is sold twice and points stay consistent after several daily runs', function () {
    seedDemo();

    foreach (range(1, 3) as $day) {
        $this->travelTo(now()->addDay()->setTime(0, 10));
        $this->artisan('cinaptic:demo-daily')->assertSuccessful();
    }

    $duplicates = DB::table('tickets')->join('bookings', 'bookings.id', '=', 'tickets.booking_id')
        ->whereIn('bookings.status', ['paid', 'pending'])
        ->groupBy('bookings.showtime_id', 'tickets.seat_code')
        ->selectRaw('bookings.showtime_id, tickets.seat_code, count(*) as n')
        ->having('n', '>', 1)->count();
    expect($duplicates)->toBe(0);

    $customer = User::where('email', 'pelanggan01@cinaptic.test')->first();
    expect((int) $customer->point_balance)
        ->toBe((int) PointTransaction::where('user_id', $customer->id)->where('type', 'earned')->sum('amount'));
});

test('bookings and tickets of real visitors are never touched', function () {
    seedDemo();
    $visitor = User::factory()->create();
    $show = Showtime::whereDate('show_date', '2026-12-26')->where('start_time', '20:15:00')->with('studio')->first();
    $free = array_values(array_diff($show->studio->seatCodes(), app(SeatService::class)->taken($show)->all()));
    $make = function (string $code, string $status, string $seat) use ($visitor, $show) {
        $booking = Booking::create(['user_id' => $visitor->id, 'showtime_id' => $show->id, 'booking_code' => $code,
            'subtotal_amount' => 45000, 'total_amount' => 45000, 'status' => $status]);
        $booking->tickets()->create(['seat_code' => $seat, 'ticket_code' => 'TKT-'.$code]);

        return $booking;
    };
    $paid = $make('UJI-LUNAS', 'paid', $free[0]);
    $pending = $make('UJI-TUNGGU', 'pending', $free[1]);

    // Dua hari kemudian jadwalnya sudah lewat
    $this->travelTo(now()->addDays(2)->setTime(0, 10));
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect($paid->fresh()->status)->toBe('paid')
        ->and($pending->fresh()->status)->toBe('pending')
        ->and($paid->tickets()->value('status'))->toBe('valid')
        ->and(Booking::where('user_id', $visitor->id)->count())->toBe(2)
        ->and(app(SeatService::class)->taken($show)->duplicates())->toBeEmpty();
});

test('tickets of synthetic customers are marked used once the film has started', function () {
    seedDemo();
    $synthetic = fn () => Ticket::where('status', 'valid')->whereHas('booking', fn ($query) => $query->paid()
        ->whereHas('user', fn ($user) => $user->where('email', 'like', 'pelanggan%@cinaptic.test'))
        ->whereHas('showtime', fn ($show) => $show->whereDate('show_date', '<=', '2026-12-25')));
    expect($synthetic()->count())->toBeGreaterThan(0);

    $this->travelTo(now()->addDay()->setTime(0, 10));
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect($synthetic()->count())->toBe(0);
});

test('schedules made or changed by the admin are kept', function () {
    seedDemo();
    $studio = Studio::where('name', 'Studio 1')->first();
    $own = Showtime::create(['movie_id' => Movie::first()->id, 'studio_id' => $studio->id, 'show_date' => '2027-01-09',
        'start_time' => '10:00:00', 'end_time' => '12:00:00', 'price' => 12345]);
    $changed = Showtime::whereDate('show_date', '2026-12-30')->first();
    $changed->update(['price' => 99000]);
    $deleted = Showtime::whereDate('show_date', '2026-12-31')->where('studio_id', $studio->id)->first();
    $deleted->bookings()->delete(); // Jadwal yang sudah punya pesanan tidak bisa dihapus
    $deleted->delete();
    $canceled = Showtime::whereDate('show_date', '2026-12-27')->where('studio_id', $studio->id)->first();
    $canceled->update(['canceled_at' => now()]);
    $soldBefore = $canceled->bookings()->count();

    $this->travelTo(now()->addDay()->setTime(0, 10));
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect(Showtime::whereDate('show_date', '2027-01-09')->where('studio_id', $studio->id)->pluck('id')->all())->toBe([$own->id])
        ->and(Showtime::whereDate('show_date', '2027-01-09')->count())->toBe(8)
        ->and($own->bookings()->count())->toBe(0)
        ->and((int) $changed->fresh()->price)->toBe(99000)
        ->and(Showtime::whereDate('show_date', '2026-12-31')->where('studio_id', $studio->id)->count())->toBe(3)
        ->and($canceled->bookings()->count())->toBe($soldBefore);
});

test('a database without the demo data is refused and left unchanged', function (Closure $prepare) {
    $prepare();
    $counts = demoDailyCounts();

    $this->artisan('cinaptic:demo-daily')
        ->expectsOutputToContain('bukan basis data demo')
        ->assertFailed();

    expect(demoDailyCounts())->toBe($counts);
})->with([
    'kosong' => [fn () => null],
    'bioskop sungguhan dengan nama studio yang sama' => [function () {
        User::factory()->create();
        Studio::create(['name' => 'Studio 1', 'capacity' => 60]);
        Movie::create(['title' => 'Film Uji', 'slug' => 'film-uji', 'duration' => 90]);
    }],
    'akun demo tanpa pelanggan sintetis' => [function () {
        test()->artisan('cinaptic:demo-accounts', ['--force' => true]);
        Studio::create(['name' => 'Studio 1', 'capacity' => 60]);
        Movie::create(['title' => 'Kurir Terakhir', 'slug' => 'kurir-terakhir', 'duration' => 107]);
    }],
]);

test('the daily command works in production without a question', function () {
    seedDemo();
    app()->detectEnvironment(fn () => 'production');
    $this->travelTo(now()->addDay()->setTime(0, 10));

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect(Showtime::whereDate('show_date', '2027-01-09')->count())->toBe(11);
});

test('two daily commands cannot run at the same time', function () {
    seedDemo();
    $counts = demoDailyCounts();
    $this->travelTo(now()->addDay()->setTime(0, 10));
    $lock = Cache::lock('cinaptic:demo-daily', 600);
    $lock->get();

    $this->artisan('cinaptic:demo-daily')->expectsOutputToContain('masih berjalan')->assertFailed();
    expect(demoDailyCounts())->toBe($counts);

    $lock->release();
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();
});

// ---------- Denah bervariasi ----------

/** Situs demo diisi sebelum studionya punya denah: kotak polos 60, 40, dan 20 kursi. */
function plainStudios(): void
{
    Studio::query()->toBase()->update(['seat_layout_id' => null]);
    foreach (['Studio 1' => 60, 'Studio 2' => 40, 'Studio 3 Premiere' => 20] as $name => $capacity) {
        Studio::where('name', $name)->toBase()->update(['capacity' => $capacity]);
    }
    SeatLayout::query()->toBase()->delete();
    // Tiket di luar kotak polos belum mungkin ada
    foreach (Studio::all() as $studio) {
        Ticket::whereNotIn('seat_code', $studio->seatCodes())
            ->whereHas('booking.showtime', fn ($query) => $query->where('studio_id', $studio->id))->toBase()->delete();
    }
}

test('plain demo studios get their own layout once, and every sold seat still exists', function () {
    seedDemo();
    plainStudios();
    $before = Ticket::count();

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    $studios = Studio::with('seatLayout')->orderBy('id')->get();
    expect($studios->pluck('capacity')->all())->toBe([89, 59, 26])
        ->and($studios->pluck('seatLayout.name')->unique())->toHaveCount(3)
        ->and(Ticket::count())->toBeGreaterThan($before);
    foreach ($studios as $studio) {
        expect(app(SeatService::class)->heldOutside($studio, $studio->seatCodes()))->toBeEmpty();
    }
    expect(app(SeatService::class)->taken(Showtime::whereDate('show_date', '2026-12-26')->where('start_time', '20:15:00')->first())->duplicates())->toBeEmpty();

    $counts = demoDailyCounts();
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();
    expect(demoDailyCounts())->toBe($counts)->and(SeatLayout::count())->toBe(3);
});

test('the layout never moves or hides the seat of a real visitor', function () {
    seedDemo();
    plainStudios();
    $show = Showtime::whereDate('show_date', '2026-12-30')->where('start_time', '20:15:00')
        ->whereRelation('studio', 'name', 'Studio 1')->with('studio')->first();
    $seat = collect($show->studio->seatCodes())->diff(app(SeatService::class)->taken($show))->last();
    $booking = Booking::create(['user_id' => User::factory()->create()->id, 'showtime_id' => $show->id, 'booking_code' => 'UJI-DENAH',
        'subtotal_amount' => 45000, 'total_amount' => 45000, 'status' => 'pending']);
    $booking->tickets()->create(['seat_code' => $seat, 'ticket_code' => 'TKT-UJI-DENAH']);

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect($booking->tickets()->sole()->seat_code)->toBe($seat)
        ->and($show->studio->fresh()->seatCodes())->toContain($seat)
        ->and(app(SeatService::class)->taken($show)->duplicates())->toBeEmpty();
});

test('a layout or capacity chosen by the admin is kept', function () {
    seedDemo();
    plainStudios();
    $own = SeatLayout::create(['name' => 'Buatan admin', 'map' => array_fill(0, 6, '1111111111')]);
    Studio::where('name', 'Studio 1')->first()->update(['seat_layout_id' => $own->id]);
    Studio::where('name', 'Studio 2')->first()->update(['capacity' => 45]);

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect(Studio::where('name', 'Studio 1')->value('seat_layout_id'))->toBe($own->id)
        ->and(Studio::where('name', 'Studio 2')->first()->only(['seat_layout_id', 'capacity']))->toBe(['seat_layout_id' => null, 'capacity' => 45])
        ->and((int) Studio::where('name', 'Studio 3 Premiere')->value('capacity'))->toBe(26);
});

test('a layout that would hide a sold seat is not applied', function () {
    seedDemo();
    plainStudios();
    $show = Showtime::whereDate('show_date', '2026-12-30')->whereRelation('studio', 'name', 'Studio 1')->first();
    $booking = Booking::create(['user_id' => User::factory()->create()->id, 'showtime_id' => $show->id, 'booking_code' => 'UJI-LUAR',
        'subtotal_amount' => 45000, 'total_amount' => 45000, 'status' => 'pending']);
    $booking->tickets()->create(['seat_code' => 'Z9', 'ticket_code' => 'TKT-UJI-LUAR']);

    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    expect((int) Studio::where('name', 'Studio 1')->value('capacity'))->toBe(60)
        ->and((int) Studio::where('name', 'Studio 2')->value('capacity'))->toBe(59);
});

test('synthetic groups sit side by side and rarely leave a single empty seat', function (bool $upgrade) {
    seedDemo();
    if ($upgrade) {
        plainStudios();
        // Kursi acak seperti di situs sebelum pembaruan ini
        foreach (Showtime::whereDate('show_date', '>', '2026-12-25')->with('studio')->get() as $show) {
            $tickets = Ticket::whereHas('booking', fn ($query) => $query->where('showtime_id', $show->id))->get();
            $seats = collect($show->studio->seatCodes())->shuffle()->all();
            $tickets->each(fn ($ticket, $i) => $ticket->update(['seat_code' => $seats[$i]]));
        }
    }
    $this->artisan('cinaptic:demo-daily')->assertSuccessful();

    $shows = Showtime::whereDate('show_date', '>', '2026-12-25')->whereRelation('studio', 'name', 'Studio 1')
        ->with(['studio', 'bookings' => fn ($query) => $query->where('status', 'paid')->whereHas('user', fn ($user) => $user->where('email', 'like', 'pelanggan%')), 'bookings.tickets'])->get();
    $pairs = $shows->flatMap->bookings->filter(fn ($booking) => $booking->tickets->count() === 2);
    $together = $pairs->filter(function ($booking) {
        [$a, $b] = $booking->tickets->pluck('seat_code')->sort(SORT_NATURAL)->values()->all();

        return $a[0] === $b[0] && abs((int) substr($a, 1) - (int) substr($b, 1)) === 1;
    });
    $service = app(SeatService::class);
    $single = $shows->sum(function ($show) use ($service) {
        $taken = $service->taken($show)->all();

        return collect($show->studio->seatRows())->sum(fn ($row) => collect($row)->filter(fn ($seat, $i) => $seat !== null && ! in_array($seat, $taken, true)
            && (($row[$i - 1] ?? null) === null || in_array($row[$i - 1], $taken, true))
            && (($row[$i + 1] ?? null) === null || in_array($row[$i + 1], $taken, true)))->count());
    });

    expect($pairs->count())->toBeGreaterThan(50)
        ->and($together->count() / $pairs->count())->toBeGreaterThan(0.95)
        ->and($single / $shows->count())->toBeLessThan(1.0);
})->with(['data baru' => false, 'situs yang sudah berjalan' => true]);
