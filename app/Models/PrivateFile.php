<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivateFile extends Model
{
    protected $fillable = [
        'team_id',
        'file_path',
        'description',
    ];
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

}
