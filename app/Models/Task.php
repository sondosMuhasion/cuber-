<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'team_id',
        'title',
        'description',
        'due_date',
        'status',
    ];
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }


    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    

}
