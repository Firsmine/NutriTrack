<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'provider_id',
        'title',
        'description',
        'activity_date',
        'location',
        'portions_served',
    ];

    public function provider(){
        return $this->belongsTo(Provider::class, 'provider_id');
    }
    public function issue(){
        return $this->hasMany(Issue::class, 'activity_id');
    }
    public function rating(){
        return $this->hasMany(Rating::class, 'activity_id');
    }
}
