<?php

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    // Film mulai 14.00, jadi penjualannya ditutup pukul 14.30
    $this->travelTo(now()->setDate(2026, 12, 25)->setTime(13, 0));
    $this->movie = Movie::create(['title' => 'Film Uji', 'slug' => 'film-uji', 'duration' => 120]);
    $this->show = Showtime::create([
        'movie_id' => $this->movie->id, 'studio_id' => Studio::create(['name' => 'Studio Uji', 'capacity' => 20])->id,
        'show_date' => '2026-12-25', 'start_time' => '14:00:00', 'end_time' => '16:00:00', 'price' => 50000,
    ]);
    $this->buyer = User::factory()->create();
});

function saleClock(string $time): void
{
    test()->travelTo(now()->setTimeFromTimeString($time));
}

/** Tombol "Pilih Kursi" hanya ada bila jadwalnya dikirim ke halaman film. */
function listedForSale(): bool
{
    return test()->get(route('movies.show', 'film-uji'))->assertOk()->viewData('page')['props']['groupedShowtimes'] !== [];
}

test('tiket masih dijual sampai 30 menit setelah film mulai', function (string $time) {
    saleClock($time);

    expect(listedForSale())->toBeTrue();
    $this->get(route('booking.show', $this->show))->assertOk();
    $this->actingAs($this->buyer)->get(route('booking.snacks', ['showtime' => $this->show, 'seats' => ['A1']]))->assertOk();
    $this->postJson(route('booking.calculate', $this->show), ['seats' => ['A1']])->assertOk();
})->with(['13:00:00', '14:00:00', '14:29:59']);

test('setelah itu jadwalnya tidak dijual lagi di semua langkah', function (string $time) {
    saleClock($time);
    $message = 'Tiket jadwal ini sudah tidak dijual. Penjualannya ditutup 30 menit setelah film mulai.';

    expect(listedForSale())->toBeFalse();
    $this->get(route('booking.show', $this->show))->assertRedirect(route('movies.show', 'film-uji'))->assertSessionHas('error', $message);
    $this->actingAs($this->buyer)->get(route('booking.snacks', ['showtime' => $this->show, 'seats' => ['A1']]))
        ->assertRedirect(route('movies.show', 'film-uji'))->assertSessionHas('error', $message);
    $this->postJson(route('booking.calculate', $this->show), ['seats' => ['A1']])->assertUnprocessable()->assertJson(['message' => $message]);
    $this->postJson(route('booking.checkout', $this->show), ['seats' => ['A1']])->assertUnprocessable()->assertJson(['message' => $message]);
    expect(Booking::count())->toBe(0);
})->with(['14:30:01', '15:30:00', '17:00:00']);

test('jadwal malam tetap dijual setelah lewat tengah malam', function () {
    $this->show->update(['start_time' => '23:45:00', 'end_time' => '23:59:00']);

    $this->travelTo(now()->setDate(2026, 12, 26)->setTime(0, 10));
    expect(listedForSale())->toBeTrue();

    $this->travelTo(now()->setTime(0, 16));
    expect(listedForSale())->toBeFalse();
});

test('snack menyusul masih bisa dibeli sampai film selesai', function () {
    $booking = Booking::create(['user_id' => $this->buyer->id, 'showtime_id' => $this->show->id, 'booking_code' => 'UJI-SNACK', 'subtotal_amount' => 0, 'total_amount' => 0, 'status' => 'paid']);
    saleClock('15:30:00');

    $this->actingAs($this->buyer)->get(route('history.add-snacks', $booking))->assertOk();
});

test('pesan galat dan pesan biasa sampai ke halaman', function (string $key) {
    $this->withSession([$key => 'Pesan uji.'])->get(route('movies.index'))
        ->assertInertia(fn (AssertableInertia $page) => $page->where("flash.{$key}", 'Pesan uji.')->whereType('flash.id', 'string'));
})->with(['message', 'error']);
