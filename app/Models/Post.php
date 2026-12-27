<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
    ];

    protected static function booted()
    {
        // Artikel terjadwal terbit saat pertama kali dibaca setelah waktunya; tidak ada cron
        static::retrieved(function (Post $post) {
            if ($post->scheduled_at && $post->scheduled_at <= now() && $post->status !== 'published') {
                $post->updateQuietly([
                    'status' => 'published',
                    'published_at' => $post->scheduled_at,
                    'scheduled_at' => null
                ]);
            }
        });

        static::saving(function (Post $post) {
            // Punya jadwal: ditahan sebagai arsip sampai waktunya, atau langsung terbit bila waktunya sudah lewat
            if ($post->scheduled_at) {
                if ($post->scheduled_at > now()) {
                    $post->status = 'archived';
                    $post->published_at = null;
                }
                else {
                    $post->status = 'published';
                    $post->published_at = $post->scheduled_at;
                    $post->scheduled_at = null;
                }
            }

            // Diterbitkan tanpa jadwal
            if ($post->status === 'published' && empty($post->published_at)) {
                $post->published_at = now();
            }

            // Ditarik kembali: tanggal terbitnya ikut dikosongkan
            if (in_array($post->status, ['draft', 'archived']) && empty($post->scheduled_at)) {
                $post->published_at = null;
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PostComment::class);
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_likes')->withPivot('created_at');
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_saves')->withPivot('created_at');
    }
}
