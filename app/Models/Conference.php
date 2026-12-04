<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'speaker',
        'date',
        'time',
        'location'
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'users_conferences'
        );
    }
}
