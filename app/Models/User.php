<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed'
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'users_roles'
        );
    }

    public function conferences()
    {
        return $this->belongsToMany(
            Conference::class,
            'users_conferences'
        );
    }
}
