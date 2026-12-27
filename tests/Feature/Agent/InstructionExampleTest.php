<?php

use App\Filament\Pages\Assistant;
use App\Filament\Widgets\QuietShowtimes;
use App\Jobs\RunAgent;
use App\Models\AgentRun;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Promo;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

beforeEach(function () {
    Queue::fake();
    // Jumat; "7 hari ke depan" adalah 26 Des - 1 Jan
    $this->travelTo(now()->setDate(2026, 12, 25)->setTime(12, 0));
    config(['agent.enabled' => true, 'agent.discount_tiers' => '10:30,20:20,30:10', 'agent.max_discount_percent' => 30]);
    $this->actingAs($this->admin = User::factory()->create(['role' => 'admin']));
    $this->studio = Studio::create(['name' => 'Studio 1', 'capacity' => 20]);
    Studio::create(['name' => 'Studio 2', 'capacity' => 10, 'type' => 'Premiere']);
});

function exampleShow(string $date, int $sold = 0): Showtime
{
    $show = Showtime::create([
        'movie_id' => Movie::firstOrCreate(['slug' => 'film-uji'], ['title' => 'Film Uji', 'duration' => 90])->id, 'studio_id' => test()->studio->id,
        'show_date' => $date, 'start_time' => '14:00:00', 'end_time' => '16:00:00', 'price' => 40000,
    ]);
    if ($sold > 0) {
        $booking = Booking::create(['user_id' => test()->admin->id, 'showtime_id' => $show->id, 'booking_code' => "UJI-{$show->id}", 'subtotal_amount' => 0, 'total_amount' => 0, 'status' => 'paid']);
        foreach (range(1, $sold) as $i) {
            $booking->tickets()->create(['seat_code' => "A{$i}", 'ticket_code' => "UJI-{$show->id}-{$i}"]);
        }
    }

    return $show;
}

/** Empat hari kerja tanpa penonton, supaya slot Senin sampai Kamis dinilai sepi. */
function exampleHistory(): void
{
    foreach (['2026-12-21', '2026-12-22', '2026-12-23', '2026-12-24'] as $date) {
        exampleShow($date);
    }
}

test('contoh instruksi mengisi formulir dan bisa langsung dijalankan', function (int $index) {
    $page = Livewire::test(Assistant::class);
    $example = $page->instance()->examples()[$index];

    $page->assertSee($example['instruction'])->call('useExample', $index)
        ->assertSchemaStateSet($example)
        ->call('start')->assertHasNoFormErrors();

    $run = AgentRun::sole();
    expect($run->instruction)->toBe($example['instruction'])->and($run->max_discount_percent)->toBe($example['max_discount_percent']);
    Queue::assertPushed(RunAgent::class);
})->with([0, 1, 2]);

test('contoh studio memakai tipe yang benar-benar ada', function () {
    expect(collect(Livewire::test(Assistant::class)->instance()->examples())->pluck('instruction')->join(' '))->toContain('Premiere');

    Studio::where('type', 'Premiere')->delete();

    expect(Livewire::test(Assistant::class)->instance()->examples())->toHaveCount(2);
});

test('contoh tidak melewati batas diskon yang diatur', function () {
    config(['agent.max_discount_percent' => 15]);

    expect(collect(Livewire::test(Assistant::class)->instance()->examples())->max('max_discount_percent'))->toBe(15);
});

test('nomor contoh yang tidak ada diabaikan', function () {
    Livewire::test(Assistant::class)->call('useExample', 99)->assertSchemaStateSet(['instruction' => null])->assertOk();
    $this->get('/admin/assistant?contoh=99')->assertOk();
});

test('dasbor menghitung jadwal sepi, kursi kosong, dan nilainya tanpa AI', function () {
    exampleHistory();
    exampleShow('2026-12-28', sold: 1); // Senin: 19 kursi kosong
    exampleShow('2026-12-29'); // Selasa: 20 kursi kosong
    exampleShow('2027-01-04'); // Di luar 7 hari

    Livewire::test(QuietShowtimes::class)
        ->assertSee('2 jadwal')->assertSee('39 kursi')->assertSee('Rp1.560.000')
        ->assertSee('/admin/assistant?contoh=1', escape: false);
    expect(AgentRun::count())->toBe(0);
});

test('jadwal sepi yang sudah punya promo dihitung terpisah', function () {
    exampleHistory();
    exampleShow('2026-12-28');
    $handled = exampleShow('2026-12-29');
    Promo::create(['name' => 'Promo Sepi', 'discount_type' => 'percentage', 'discount_value' => 30, 'start_date' => now(), 'end_date' => now()->addWeek(), 'targets_showtimes' => true])
        ->showtimes()->attach($handled);

    Livewire::test(QuietShowtimes::class)->assertSee('1 jadwal')->assertSee('1 jadwal sepi lain sudah punya promo atau usulan');
});

test('dasbor menyebut bila tidak ada jadwal sepi', function () {
    Livewire::test(QuietShowtimes::class)->assertSee('Tidak ada jadwal sepi')->assertDontSee('contoh=1');
});

test('pengaturan agen yang salah tidak merusak dasbor', function () {
    config(['agent.discount_tiers' => 'salah']);

    Livewire::test(QuietShowtimes::class)->assertOk()->assertSee('belum bisa dihitung');
    $this->get('/admin')->assertOk();
});

test('tombol di dasbor membuka Asisten dengan instruksi yang sudah terisi', function () {
    Livewire::withQueryParams(['contoh' => 1])->test(Assistant::class)
        ->assertSchemaStateSet(['instruction' => 'Isi jadwal sepi 7 hari ke depan.', 'period' => 'next_7_days']);

    expect(AgentRun::count())->toBe(0);
});
