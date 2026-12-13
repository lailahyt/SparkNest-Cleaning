<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequest extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_REPLIED = 'replied';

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
}
