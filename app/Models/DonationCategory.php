<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonationCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}