<?php

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Promo;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use App\Services\PromoService;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    // Jumat
    $this->travelTo(now()->setDate(2026, 12, 25)->setTime(12, 0));
    $this->studio = Studio::create(['name' => 'Studio Uji', 'capacity' => 4]);
    $this->show = labelShow();
});

function labelShow(string $movie = 'Film Uji', int $day = 2, int $price = 50000, array $values = []): Showtime
{
    return Showtime::create($values + [
        'movie_id' => Movie::firstOrCreate(['slug' => str($movie)->slug()], ['title' => $movie, 'duration' => 90])->id,
        'studio_id' => test()->studio->id, 'show_date' => now()->addDays($day)->toDateString(),
        'start_time' => '14:00:00', 'end_time' => '16:00:00', 'price' => $price,
    ]);
}

/** Bentuknya sama dengan promo dari Asisten: tanpa kode dan hanya untuk jadwal ini. */
function labelPromo(array $showtimes, array $values = [], array $rules = []): Promo
{
    $promo = Promo::create($values + [
        'name' => 'Promo Sepi', 'discount_type' => 'percentage', 'discount_value' => 30, 'max_discount' => 60000,
        'start_date' => now()->subDay(), 'end_date' => now()->addWeek(), 'targets_showtimes' => $showtimes !== [],
    ]);
    $promo->showtimes()->attach(collect($showtimes)->pluck('id'));
    foreach ($rules as $type => $value) {
        $promo->rules()->create(['rule_type' => $type, 'rule_value' => $value]);
    }

    return $promo;
}

function shownPromo(Showtime $showtime): ?array
{
    $page = test()->get(route('movies.show', $showtime->movie->slug))->assertOk()->viewData('page');

    return collect($page['props']['groupedShowtimes'])->flatten(1)->firstWhere('id', $showtime->id)['promo'];
}

test('halaman film menampilkan harga promo di jadwal targetnya saja', function () {
    $other = labelShow(day: 3);
    labelPromo([$this->show]);

    expect(shownPromo($this->show))->toBe(['name' => 'Promo Sepi', 'price' => 35000, 'percent' => 30, 'max_discount' => 60000])
        ->and(shownPromo($other))->toBeNull();
});

test('harga di label sama dengan yang dibayar pembeli satu tiket', function (array $values, array $rules) {
    labelPromo([], $values, $rules);
    $paid = app(PromoService::class)->calculate(50000, 1, null, false, User::factory()->create(), $this->show);

    expect(shownPromo($this->show)['price'] ?? 50000)->toBe($paid['total_amount']);
})->with([
    'persentase' => [[], []],
    'potongan tetap' => [['discount_type' => 'fixed', 'discount_value' => 15000, 'max_discount' => null], []],
    'potongannya dibatasi' => [['max_discount' => 5000], []],
    'butuh tiga tiket' => [[], ['min_ticket_qty' => 3]],
    'butuh belanja lebih besar' => [[], ['min_purchase_amount' => 100000]],
    'hari pembeliannya cocok' => [[], ['specific_day' => 'Friday']],
    'hari pembelian lain' => [[], ['specific_day' => 'Tuesday']],
    'kuota habis' => [['quota' => 0], []],
    'belum mulai' => [['start_date' => '2026-12-26 00:00:00'], []],
    'sudah berakhir' => [['end_date' => '2026-12-25 11:00:00'], []],
]);

test('promo dengan kode tidak ditampilkan sebagai harga promo', function () {
    labelPromo([$this->show], ['code' => 'SEPI30']);

    expect(shownPromo($this->show))->toBeNull();
});

test('persen di label mengikuti potongan yang benar-benar didapat', function () {
    labelPromo([$this->show], ['max_discount' => 5000]);

    expect(shownPromo($this->show))->toMatchArray(['price' => 45000, 'percent' => 10]);
});

test('promo terbesar yang ditampilkan bila ada beberapa', function () {
    labelPromo([$this->show], ['name' => 'Kecil', 'discount_value' => 10]);
    labelPromo([$this->show], ['name' => 'Besar', 'discount_value' => 25]);

    expect(shownPromo($this->show)['name'])->toBe('Besar');
});

test('menambah jadwal tidak menambah kueri', function () {
    labelPromo([$this->show]);
    $count = function (): int {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('movies.show', 'film-uji'))->assertOk();

        return count(DB::getQueryLog());
    };
    $before = $count();
    labelPromo(array_map(fn (int $day) => labelShow(day: $day), range(3, 12)));

    // Satu promo lagi hanya menambah satu pembacaan tanpa kueri per jadwal
    expect($count())->toBe($before);
});

test('beranda menampilkan film yang jadwalnya sedang didiskon', function () {
    $second = labelShow('Film Lain', day: 1, price: 40000);
    labelShow('Film Tanpa Promo');
    labelPromo([$this->show, labelShow(day: 5)], ['discount_value' => 20]);
    labelPromo([$second], ['discount_value' => 30]);

    $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page
        ->has('promoMovies', 2)
        ->where('promoMovies.0', ['title' => 'Film Lain', 'slug' => 'film-lain', 'poster' => null, 'percent' => 30, 'price' => 28000,
            'showtimes' => 1, 'next' => 'Sab, 26 Des 14.00'])
        ->where('promoMovies.1.slug', 'film-uji')
        ->where('promoMovies.1.showtimes', 2)
        ->where('promoMovies.1.next', 'Min, 27 Des 14.00')
    );
});

test('beranda tidak menawarkan jadwal yang tidak bisa dibeli', function (string $reason) {
    labelPromo([$this->show]);

    match ($reason) {
        'dibatalkan' => $this->show->update(['canceled_at' => now()]),
        'sudah selesai' => $this->show->update(['show_date' => '2026-12-24']),
        'habis' => collect(['A1', 'A2', 'A3', 'A4'])->each(fn (string $seat) => Booking::firstOrCreate(['booking_code' => 'UJI-HABIS'], [
            'user_id' => User::factory()->create()->id, 'showtime_id' => $this->show->id, 'subtotal_amount' => 0, 'total_amount' => 0, 'status' => 'pending',
        ])->tickets()->create(['seat_code' => $seat, 'ticket_code' => "UJI-{$seat}"])),
    };

    $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page->has('promoMovies', 0));
})->with(['dibatalkan', 'sudah selesai', 'habis']);

test('bagian promo di beranda disembunyikan saat penonton mencari film', function () {
    labelPromo([$this->show]);

    $this->get(route('home', ['search' => 'Uji']))->assertInertia(fn (AssertableInertia $page) => $page->has('promoMovies', 0));
});

test('halaman kursi dan hitungan checkout menyebut promonya', function () {
    labelPromo([$this->show]);

    $this->get(route('booking.show', $this->show))->assertInertia(fn (AssertableInertia $page) => $page
        ->where('showtime.promo.name', 'Promo Sepi'));

    $this->actingAs(User::factory()->create())->postJson(route('booking.calculate', $this->show), ['seats' => ['A1']])
        ->assertOk()->assertJson(['promo_name' => 'Promo Sepi', 'total_amount' => 35000]);
});

test('membaca label tidak mengubah promo', function () {
    $promo = labelPromo([$this->show]);
    $before = $promo->fresh()->getAttributes();

    $this->get(route('home'))->assertOk();
    shownPromo($this->show);

    expect($promo->fresh()->getAttributes())->toBe($before);
});
