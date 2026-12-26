<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'team_id',
        'title',
        'description',
        'scheduled_at',
    ];
     public function team()
    {
        return $this->belongsTo(Team::class);
    }
    
}
