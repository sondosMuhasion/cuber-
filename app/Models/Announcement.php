<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'team_id',
        'title',
        'content',
    ];
    public function team()
    {
        return $this->belongsTo(Team::class);
    }


    public function comments()
    {
        return $this->hasMany(AnnouncementComment::class);
    }
}
