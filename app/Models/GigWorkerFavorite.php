<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GigWorkerFavorite extends Model
{
    use HasFactory;

    // If your table name is different
    protected $table = 'gig_worker_favorites';

    // Mass assignable fields
    protected $fillable = ['host_id', 'worker_id'];

    // Relationships

    // The host (who favorited the worker)
    public function host()
    {
        return $this->belongsTo(UserTemp::class, 'host_id');
    }

    // The worker who was favorited
    public function worker()
    {
        return $this->belongsTo(UserTemp::class, 'worker_id');
    }
}