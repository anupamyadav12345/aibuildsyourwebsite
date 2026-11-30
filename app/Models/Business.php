<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    protected $fillable = [
        'business_name',
        'city',
        'website_url',
        'instagram_url',
        'facebook_url',
        'google_business_url',
        'website_content',
        'instagram_content',
        'facebook_content',
        'google_business_content',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(BusinessFile::class);
    }

    public function generatedWeb(): HasOne
    {
        return $this->hasOne(GeneratedWebsite::class);
    }
}
