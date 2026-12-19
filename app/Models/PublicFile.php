<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicFile extends Model
{
     public function team()
    {
        return $this->belongsTo(Team::class);
    }

}
