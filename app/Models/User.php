<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'avatar', 'housing_location', 'marital_status', 'facebook', 'instagram', 'linkedin', 'github', 'twitter'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];

    }
public function meetings(){
    return $this-> hasMany(Meeting::class);

    }
    public function massages(){
    return $this->hasMany(Massages::class);

    }
    public function publicFiles()
    {
        return $this->hasMany(PublicFile::class);
    }


    public function privateFiles()
    {
        return $this->hasMany(PrivateFile::class);
    }


    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

}

