<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessFile extends Model
{
    
    protected $table = 'business_files';

    protected $fillable = [
        'business_id',
        'file_type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'expected_text'
    ];

     public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
