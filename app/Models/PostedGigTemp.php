<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostedGigTemp extends Model
{
    protected $table = 'posted_gigs_temp';

    protected $fillable = [
        'user_id',
        'post_title',
        'post_message',
        'position_needed',
        'slots',
        'payment_amount',
        'location',
        'category',
        'scheduled_date',
        'type',
        'offered_to_user_id',
        'required_position',
        'required_level',
        'latitude',
        'longitude',
        'required_level_min',
        'required_level_max',
    ];

    // Host who posted
    public function host()
    {
        return $this->belongsTo(UserTemp::class, 'user_id');
    }

    // All applications to this gig
    public function applications()
    {
        return $this->hasMany(GigApplicationTemp::class, 'gig_id');
    }
}
