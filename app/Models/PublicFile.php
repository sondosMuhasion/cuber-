<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicFile extends Model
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

}
