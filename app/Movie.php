<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\User;

class Movie extends Model
{
    protected $fillable = ['imdb_id', 'title', 'poster'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}

