<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }


    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

}
