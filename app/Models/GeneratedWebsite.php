<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedWebsite extends Model
{
    protected $fillable = [
        'business_id',
        'website_content',
    ];

    protected function casts(): array
    {
        return [
            'website_content' => 'array',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
