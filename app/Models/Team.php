<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name',
        'description',
        'owner_id',
    ];
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }


    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }


    public function meetings()
    {
        return $this->hasMany(Meeting::class);
    }


    public function messages()
    {
        return $this->hasMany(Massages::class);
    }


    public function publicfiles()
    {
        return $this->hasMany(PublicFile::class);
    }


}
