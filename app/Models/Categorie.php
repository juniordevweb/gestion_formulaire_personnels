<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TypeCategorie;

class Categorie extends Model
{

    protected $fillable = [
        'idCategorie',
        'typeCategorie',
    ];

    protected $casts = [
        'typeCategorie' => TypeCategorie::class,
    ];
}