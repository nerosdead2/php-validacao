<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class album extends Model
{
    protected $fillable = [
        'title',
        'artist',
        'release_year',
        'genre'
    ];
}
