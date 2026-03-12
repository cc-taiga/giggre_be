<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GigMessage extends Model
{
    protected $fillable = ['gig_id', 'sender_id', 'message'];

    public function sender()
    {
        return $this->belongsTo(UserTemp::class, 'sender_id');
    }
}