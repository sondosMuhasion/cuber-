<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Massages extends Model
{
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
