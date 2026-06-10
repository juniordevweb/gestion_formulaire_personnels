<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{

    protected $fillable = [
        'code_str',
        'sigle_str',
        'libelle_structure',
        'email_str',
        'etat_str',
        'id_type_structure',
        'code_ia',
        'code_ief',
        'code_commune',
        'categorie_structure',
        'libelle_ia',
        'libelle_ief',
        'libelle_commune',
        'cycle',
        'id_cycle',
        'date_modification',
        'code_str_parent',
    ];
}