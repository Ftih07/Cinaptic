<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Category;
use App\Models\Post;
use App\Models\Showtime;
use App\Services\PromoService;
use App\Services\SeatService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    private const MAX_PROMO_MOVIES = 6;

    public function index(Request $request, PromoService $promos, SeatService $seats): Response
    {
        // Saringan ini berlaku untuk daftar sedang tayang dan akan tayang
        $query = Movie::with('categories');

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->genre) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->genre);
            });
        }

        if ($request->duration) {
            $query->where('duration', '<=', (int) $request->duration);
        }

        if ($request->date === 'today') {
            $query->whereHas('showtimes', function ($q) {
                $q->whereDate('show_date', now());
            });
        } elseif ($request->date === 'week') {
            $query->whereHas('showtimes', function ($q) {
                $q->whereBetween('show_date', [now()->startOfWeek(), now()->endOfWeek()]);
            });
        }

        // Sedang tayang: punya jadwal mulai hari ini
        $nowShowing = (clone $query)->whereHas('showtimes', function ($q) {
            $q->whereDate('show_date', '>=', now());
        })->latest()->take(12)->get();

        // Akan tayang: belum punya jadwal sama sekali, jadi selalu kosong bila pembeli menyaring menurut tanggal
        $comingSoon = (clone $query)->whereDoesntHave('showtimes')
            ->latest()
            ->take(12)
            ->get();

        $latestPosts = Post::where('status', 'published')
            ->latest('published_at')
            ->take(4)
            ->get();

        return Inertia::render('Home', [
            'nowShowing' => $nowShowing,
            'comingSoon' => $comingSoon,
            'allGenres' => Category::select('id', 'name')->get(),
            'filters' => $request->only(['search', 'genre', 'duration', 'date']),
            'latestPosts' => $latestPosts,
            'promoMovies' => $request->anyFilled(['search', 'genre', 'duration', 'date']) ? [] : $this->promoMovies($promos, $seats),
        ]);
    }

    /** @return Collection<int, array<string, mixed>> Film dengan jadwal yang sedang didiskon otomatis, dari diskon terbesar */
    private function promoMovies(PromoService $promos, SeatService $seats): Collection
    {
        $showtimes = Showtime::onSale()->with(['movie', 'studio'])->orderBy('show_date')->orderBy('start_time')->get();
        $promos->fillPromos($showtimes);
        $promoted = $showtimes->filter(fn (Showtime $showtime) => $showtime->promo !== null);
        $seats->fillSeatsLeft($promoted);

        return $promoted->toBase()->filter(fn (Showtime $showtime) => $showtime->seats_left > 0)->groupBy('movie_id')
            ->map(fn (Collection $shows) => [
                ...$shows->first()->movie->only(['title', 'slug', 'poster']),
                'percent' => $shows->max('promo.percent'),
                'price' => $shows->min('promo.price'),
                'showtimes' => $shows->count(),
                'next' => $shows->first()->startsAt()->locale('id')->isoFormat('ddd, D MMM HH.mm'),
            ])
            ->sortByDesc('percent')->take(self::MAX_PROMO_MOVIES)->values();
    }
}
