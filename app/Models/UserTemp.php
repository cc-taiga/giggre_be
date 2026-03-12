<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserTemp extends Authenticatable
{
    protected $table = 'users_temp';

    // fillable fields
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_picture',
        'phone',
        'skills'
    ];

    // hide password in JSON
    protected $hidden = ['password'];

    protected $casts = [
        'skills' => 'array'
    ];

    // relationships

    // Host -> Posted gigs
    public function postedGigs()
    {
        return $this->hasMany(PostedGigTemp::class, 'user_id');
    }

    // Worker -> Applications
    public function applications()
    {
        return $this->hasMany(GigApplicationTemp::class, 'user_id');
    }


}
