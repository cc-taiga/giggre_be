<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GigApplicationTemp extends Model
{
    protected $table = 'gig_applications_temp';

    protected $fillable = [
        'gig_id',
        'user_id',
        'position_applied',
        'status',
        'progress'
    ];

    // Worker who applied
    public function worker()
    {
        return $this->belongsTo(UserTemp::class, 'user_id');
    }

    // The gig applied to
    public function gig()
    {
        return $this->belongsTo(PostedGigTemp::class, 'gig_id');
    }
}
