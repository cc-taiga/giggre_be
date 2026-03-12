<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLocation extends Model
{
    protected $fillable = ['user_id', 'latitude', 'longitude'];

    // Relationship with user
    public function user()
    {
        return $this->belongsTo(UserTemp::class, 'user_id');
    }
}