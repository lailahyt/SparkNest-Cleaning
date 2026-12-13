<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class QuoteRequest extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_REPLIED = 'replied';
    public const STATUSES = [
        self::STATUS_NEW     => 'New',
        self::STATUS_REPLIED => 'Replied',
    ];

    // kode tersimpan => label tampil
    public const HOME_SIZES = [
        'studio' => 'Studio',
        '1-2'    => '1–2 bedrooms',
        '3-4'    => '3–4 bedrooms',
        '5+'     => '5+ bedrooms',
    ];

    protected $fillable = [
        'name',
        'email',
        'service_id',
        'home_size',
        'preferred_date',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        // Escape % dan _ supaya diperlakukan sebagai huruf biasa, bukan karakter wildcard.
        $like = '%' . addcslashes($term, '%_\\') . '%';

        // Dibungkus closure: name ATAU email, lalu digabung dengan filter lain memakai AND.
        return $query->where(fn(Builder $q) => $q
            ->where('name', 'like', $like)
            ->orWhere('email', 'like', $like));
    }
}
