<?php

use App\Models\Booking;
use App\Models\Movie;
use App\Models\SeatLayout;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Testing\TestResponse;
use Midtrans\MT_Tests;

require_once __DIR__.'/../Support/MT_Tests.php';

beforeEach(function () {
    MT_Tests::fakeSnapToken();

    $this->studio = Studio::create(['name' => 'Studio Uji', 'capacity' => 20]); // A1-A10 dan B1-B10
    $this->showtime = Showtime::create([
        'movie_id' => Movie::create(['title' => 'Film Uji', 'slug' => 'film-uji', 'duration' => 90])->id,
        'studio_id' => $this->studio->id,
        'show_date' => now()->addDay()->toDateString(),
        'start_time' => '12:00:00',
        'end_time' => '14:00:00',
        'price' => 40000,
    ]);
    $this->buyer = User::factory()->create();
});

afterEach(fn () => MT_Tests::reset());

function takeSeats(array $seats, string $status = 'paid'): void
{
    $booking = Booking::create([
        'user_id' => User::factory()->create()->id,
        'showtime_id' => test()->showtime->id,
        'booking_code' => 'CNP-UJI-'.fake()->unique()->numerify('######'),
        'subtotal_amount' => 40000,
        'total_amount' => 40000,
        'status' => $status,
    ]);

    foreach ($seats as $seat) {
        $booking->tickets()->create(['seat_code' => $seat, 'ticket_code' => 'TKT-'.fake()->unique()->numerify('######')]);
    }
}

function chooseSeats(array $seats): TestResponse
{
    return test()->actingAs(test()->buyer)->get(route('booking.snacks', ['showtime' => test()->showtime, 'seats' => $seats]));
}

function gapMessage(string $seats): string
{
    return "Kursi {$seats} akan tersisa sendirian. Geser pilihan Anda supaya tidak ada satu kursi kosong yang terjepit.";
}

test('pilihan yang menyisakan satu kursi kosong ditolak', function (array $taken, array $chosen, string $left) {
    if ($taken !== []) {
        takeSeats($taken);
    }

    chooseSeats($chosen)
        ->assertRedirect(route('booking.show', $this->showtime))
        ->assertSessionHas('error', gapMessage($left));

    // Pemeriksaan di halaman bisa dilewati, jadi checkout menolaknya juga
    $this->postJson(route('booking.checkout', $this->showtime), ['seats' => $chosen])
        ->assertConflict()->assertJson(['message' => gapMessage($left)]);

    expect(Booking::where('user_id', $this->buyer->id)->exists())->toBeFalse();
})->with([
    'terjepit kursi terisi' => [['A5'], ['A7', 'A10'], 'A6'],
    'terjepit dua pilihan sendiri' => [[], ['A1', 'A3'], 'A2'],
    'di tepi kiri' => [[], ['A2'], 'A1'],
    'di tepi kanan' => [[], ['A9'], 'A10'],
    'tengah dari tiga kursi kosong' => [['A4'], ['A2'], 'A1, A3'],
    'lebih dari satu baris' => [[], ['A2', 'B9'], 'A1, B10'],
]);

test('pilihan yang tidak menyisakan satu kursi kosong diterima', function (array $taken, array $chosen) {
    if ($taken !== []) {
        takeSeats($taken);
    }

    chooseSeats($chosen)->assertOk();
    $this->postJson(route('booking.checkout', $this->showtime), ['seats' => $chosen])->assertOk();
})->with([
    'menempel di tepi' => [[], ['A1', 'A2']],
    'menempel kursi terisi' => [['A5'], ['A6', 'A7']],
    'sisa dua kursi' => [[], ['A3', 'A4']],
    'urutan klik tidak berpengaruh' => [[], ['A3', 'A1', 'A2']],
    'baris lain tidak dianggap bersebelahan' => [[], ['A10', 'B1']],
    'kursi yang memang sudah sendirian' => [['A2'], ['A1']],
    'kursi sendirian milik orang lain bukan salah pembeli' => [['A2'], ['A3', 'A4']],
    // Memilih kursi mana pun di celah ini tetap menyisakan satu, jadi menolaknya hanya membuang penjualan
    'celah dua kursi untuk satu orang' => [['A3'], ['A1']],
    'celah tiga kursi untuk dua orang' => [['A4'], ['A2', 'A3']],
]);

test('lorong dihitung sebagai tepi', function () {
    $layout = SeatLayout::create(['name' => 'Berlorong', 'map' => ['11110111']]); // A1-A4, lorong, A5-A7
    $this->studio->update(['seat_layout_id' => $layout->id]);

    chooseSeats(['A3'])->assertSessionHas('error', gapMessage('A4'));
    chooseSeats(['A4', 'A5'])->assertOk();
});

test('kursi yang belum dibayar ikut dihitung, dan yang kedaluwarsa tidak', function () {
    takeSeats(['A5'], 'pending');
    chooseSeats(['A7', 'A8'])->assertSessionHas('error', gapMessage('A6'));

    Booking::query()->update(['created_at' => now()->subMinutes(30)]);
    chooseSeats(['A7', 'A8'])->assertOk();
});
