<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TypeCycle;

class CycleIntervention extends Model
{

    protected $fillable = [
        'idCycle',
        'typeCycle',
    ];

    protected $casts = [
        'typeCycle' => TypeCycle::class,
    ];
}