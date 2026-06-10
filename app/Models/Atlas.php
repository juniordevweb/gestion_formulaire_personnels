<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atlas extends Model
{

    protected $fillable = [
        'id_atlas',           
        'libelle_structure', 
        'id_parent_atlas',    
        'id_hierarchie',      
        'libelle_hierarchie', 
    ];
}