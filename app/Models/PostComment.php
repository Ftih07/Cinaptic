<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostComment extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    protected static function booted()
    {
        static::updated(function (PostComment $comment) {
            // Balasan ikut disembunyikan bersama komentar utamanya
            if ($comment->wasChanged('is_approved') && $comment->is_approved === false) {
                $comment->replies()->update(['is_approved' => false]);
            }
        });

        static::deleted(function (PostComment $comment) {
            $comment->replies()->delete();
        });
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(PostComment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(PostComment::class, 'parent_id');
    }
}
