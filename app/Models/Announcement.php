<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public function team()
    {
        return $this->belongsTo(Team::class);
    }


    public function comments()
    {
        return $this->hasMany(AnnouncementComment::class);
    }
}
