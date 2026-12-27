<?php

use App\Filament\Resources\Movies\Pages\CreateMovie;
use App\Filament\Resources\Movies\Pages\EditMovie;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Showtimes\Pages\ListShowtimes;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo(now()->setDate(2026, 12, 25)->setTime(12, 0));
    Storage::fake('public');
    $this->actingAs($this->admin = User::factory()->create(['role' => 'admin']));
    $this->movie = Movie::create(['title' => 'Film Uji', 'slug' => 'film-uji', 'duration' => 90]);
    $this->studio = Studio::create(['name' => 'Studio Uji', 'capacity' => 20]);
});

function panelShow(string $date, array $values = []): Showtime
{
    return Showtime::create($values + ['movie_id' => test()->movie->id, 'studio_id' => test()->studio->id, 'show_date' => $date, 'start_time' => '10:00:00', 'end_time' => '11:30:00', 'price' => 40000]);
}

function svgUpload(string $name = 'gambar.svg'): UploadedFile
{
    return UploadedFile::fake()->createWithContent($name, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
}

test('panel menolak gambar SVG karena bisa berisi skrip', function (string $page, string $field) {
    Livewire::test($page)->fillForm([$field => svgUpload()])->call('create')->assertHasFormErrors([$field]);
    Livewire::test($page)->fillForm([$field => UploadedFile::fake()->image('gambar.jpg')])->call('create')->assertHasNoFormErrors([$field]);
})->with([
    'poster film' => [CreateMovie::class, 'poster'],
    'foto produk' => [CreateProduct::class, 'image'],
    'gambar artikel' => [CreatePost::class, 'thumbnail'],
]);

test('film demo yang posternya SVG tetap bisa disimpan', function () {
    Storage::disk('public')->put('movie-posters/demo.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    $this->movie->update(['poster' => 'movie-posters/demo.svg', 'description' => 'Uji']);

    Livewire::test(EditMovie::class, ['record' => $this->movie->getRouteKey()])->fillForm(['duration' => 95])->call('save')->assertHasNoFormErrors(['poster']);

    expect($this->movie->fresh()->poster)->toBe('movie-posters/demo.svg');
});

test('peran tidak bisa diisi lewat input massal', function () {
    $user = User::create(['name' => 'Uji', 'email' => 'uji@contoh.test', 'password' => 'rahasia-uji', 'role' => 'admin']);
    $user->update(['role' => 'admin']);

    expect($user->fresh()->role)->toBe('customer');
});

test('daftar jadwal mulai dari hari ini dan jadwal lama tetap bisa dicari', function () {
    [$old, $today, $next] = [panelShow('2026-12-24'), panelShow('2026-12-25'), panelShow('2026-12-26')];

    Livewire::test(ListShowtimes::class)
        ->assertCanSeeTableRecords([$today, $next], inOrder: true)->assertCanNotSeeTableRecords([$old])
        ->filterTable('time', 'past')->assertCanSeeTableRecords([$old])->assertCanNotSeeTableRecords([$today, $next])
        ->filterTable('time', null)->assertCanSeeTableRecords([$old, $today, $next]);
});

test('jadwal di hari yang sama diurutkan menurut jam', function () {
    $late = panelShow('2026-12-26', ['start_time' => '19:00:00']);
    $early = panelShow('2026-12-26');

    Livewire::test(ListShowtimes::class)->assertCanSeeTableRecords([$early, $late], inOrder: true);
});

test('daftar jadwal menampilkan kursi yang terisi', function () {
    $show = panelShow('2026-12-26');
    foreach (['paid' => ['A1', 'A2'], 'pending' => ['A3'], 'expired' => ['A4'], 'canceled' => ['A5']] as $status => $seats) {
        $booking = Booking::create(['user_id' => $this->admin->id, 'showtime_id' => $show->id, 'booking_code' => "UJI-{$status}", 'subtotal_amount' => 0, 'total_amount' => 0, 'status' => $status]);
        foreach ($seats as $seat) {
            $booking->tickets()->create(['seat_code' => $seat, 'ticket_code' => "UJI-{$seat}"]);
        }
    }

    Livewire::test(ListShowtimes::class)->assertTableColumnStateSet('filled', '3/20', $show);
});

test('dasbor tidak menampilkan kartu iklan Filament', function () {
    expect(filament()->getPanel('admin')->getWidgets())->not->toContain(FilamentInfoWidget::class);
});
