<?php

namespace App\Services;

use Illuminate\Support\Str;

/** Judul, ringkasan, dan gambar untuk pratinjau tautan. Ditulis di app.blade.php. */
class PageMeta
{
    private const DEFAULT_IMAGE = 'images/cinaptic-og.png';

    /**
     * @param  string|null  $image  Lokasi berkas di disk public
     * @return array{title: string, description: string, image: string, type: string, url: string}
     */
    public static function for(?string $title = null, ?string $description = null, ?string $image = null, string $type = 'website'): array
    {
        // WhatsApp dan Facebook tidak menampilkan SVG
        $usable = $image !== null && preg_match('/\.(jpe?g|png|webp)$/i', $image) === 1;
        $site = rtrim((string) config('app.url'), '/');

        return [
            'title' => $title === null ? 'Cinaptic - Booking Tiket Bioskop' : "{$title} | Cinaptic",
            'description' => Str::limit(Str::squish(strip_tags((string) $description)), 200)
                ?: 'Pesan tiket bioskop dan camilan tanpa antre, langsung pilih kursinya.',
            'image' => $site.'/'.($usable ? 'storage/'.$image : self::DEFAULT_IMAGE),
            'type' => $type,
            'url' => $site.request()->getPathInfo(),
        ];
    }
}
