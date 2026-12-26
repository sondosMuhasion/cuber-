<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Massages extends Model
{
    protected $fillable = [
        'user_id',
        'message',
        'is_read',
    ];
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
}
