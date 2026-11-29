<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    //let add the fillable this is useful suppose i the user send the data and if some unwanted data comes then it will not insert that unwanted data

    protected $fillable = [
        'business_name',
        'city',
        'website_url',
        'instagram_url',
        'facebook_url',
        'google_business_url',
    ];

    public function files(): HasMany
{
    return $this->hasMany(BusinessFile::class);
}
}
