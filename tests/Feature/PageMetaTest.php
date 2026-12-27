<?php

use App\Models\Movie;
use App\Models\Post;
use App\Models\User;

/** Isi tag yang dibaca WhatsApp. Aplikasinya tidak menjalankan JavaScript, jadi harus sudah ada di HTML dari server. */
function previewTags(string $url): array
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="utf-8"?>'.test()->get($url)->assertOk()->getContent());
    $tags = ['title' => $dom->getElementsByTagName('title')->item(0)->textContent];

    foreach ($dom->getElementsByTagName('meta') as $meta) {
        $key = $meta->getAttribute('property') ?: $meta->getAttribute('name');
        expect($tags)->not->toHaveKey($key);
        $tags[$key] = $meta->getAttribute('content');
    }

    return $tags;
}

beforeEach(fn () => config(['app.url' => 'https://bioskop.test']));

test('tautan film menampilkan judul, sinopsis, dan posternya', function () {
    Movie::create(['title' => 'Film "Uji" & Kawan', 'slug' => 'film-uji', 'duration' => 90, 'description' => "Baris satu.\nBaris dua ".str_repeat('panjang ', 60), 'poster' => 'movie-posters/uji.jpg']);

    $tags = previewTags('/movies/film-uji');

    expect($tags['title'])->toBe('Film "Uji" & Kawan | Cinaptic')
        ->and($tags['og:title'])->toBe('Film "Uji" & Kawan | Cinaptic')
        ->and($tags['og:description'])->toStartWith('Baris satu. Baris dua')
        ->and(mb_strlen($tags['og:description']))->toBeLessThanOrEqual(203)
        ->and($tags['description'])->toBe($tags['og:description'])
        ->and($tags['og:image'])->toBe('https://bioskop.test/storage/movie-posters/uji.jpg')
        ->and($tags['og:url'])->toBe('https://bioskop.test/movies/film-uji');
});

test('poster yang tidak bisa ditampilkan WhatsApp diganti gambar situs', function (?string $poster) {
    Movie::create(['title' => 'Film Uji', 'slug' => 'film-uji', 'duration' => 90, 'poster' => $poster]);

    expect(previewTags('/movies/film-uji')['og:image'])->toBe('https://bioskop.test/images/cinaptic-og.png');
})->with(['svg' => 'movie-posters/demo.svg', 'tanpa poster' => null]);

test('tautan artikel menampilkan ringkasannya', function () {
    Post::create(['author_id' => User::factory()->create()->id, 'title' => 'Artikel Uji', 'slug' => 'artikel-uji', 'content' => 'Isi', 'excerpt' => 'Ringkasan uji.', 'type' => 'article', 'status' => 'published', 'published_at' => now()->subDay()]);

    expect(previewTags('/posts/artikel-uji'))->toMatchArray(['og:title' => 'Artikel Uji | Cinaptic', 'og:description' => 'Ringkasan uji.', 'og:type' => 'article']);
});

test('halaman lain memakai judul dan gambar umum', function () {
    expect(previewTags('/movies'))->toMatchArray([
        'og:title' => 'Cinaptic - Booking Tiket Bioskop',
        'og:image' => 'https://bioskop.test/images/cinaptic-og.png',
        'og:url' => 'https://bioskop.test/movies',
    ]);
});

test('gambar yang dirujuk halaman dan panel benar-benar ada', function () {
    $files = collect([...glob(resource_path('js/pages').'/{*,*/*}.tsx', GLOB_BRACE), ...glob(resource_path('js/{lib,layouts,components}').'/*.{ts,tsx}', GLOB_BRACE), ...glob(app_path('Filament/Resources/*/Tables/*.php'))]);
    $code = $files->map(fn (string $file) => file_get_contents($file))->join("\n");

    expect($code)->not->toMatch('/via\.placeholder|placehold\.co|favicon\.svg/');
    preg_match_all('#/images/[\w.-]+#', $code, $images);
    expect($images[0])->not->toBeEmpty();
    foreach (array_unique($images[0]) as $image) {
        expect(public_path($image))->toBeFile();
    }
});

test('halaman dashboard bawaan kerangka sudah tidak ada', function () {
    $this->actingAs(User::factory()->create())->get('/dashboard')->assertNotFound();
});
