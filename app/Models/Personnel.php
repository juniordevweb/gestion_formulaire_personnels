<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table = 'personnels';

    protected $fillable = [
        'prenom',
        'nom',
        'dateNaissance',
        'lieuNaissance',
        'sexe',
        'indicatifPays',
        'numTel',
        'numW',
        'addMail',
        'nationalite',
        'diplome',
        'certificat',
        'categorie_id',
        'cycle_id',
        'id_atlas',
        'zone_residence',       
        'situation_handicap',   
        'formulaire_complete',
        'completed_at',
    ];

    protected $casts = [
        'formulaire_complete' => 'boolean',
        'completed_at'        => 'datetime',
    ];

    public function getChampsManquants(): array
    {
        $champs = [
            'prenom', 'nom', 'dateNaissance', 'lieuNaissance',
            'sexe', 'indicatifPays', 'numTel', 'numW',
            'addMail', 'nationalite', 'diplome', 'certificat',
            'categorie_id', 'cycle_id', 'id_atlas',
            'zone_residence', 'situation_handicap',
        ];

        $manquants = [];
        foreach ($champs as $champ) {
            $valeur = $this->$champ;
            if ($valeur === null || $valeur === 'NULL' || trim((string)$valeur) === '') {
                $manquants[] = $champ;
            }
        }
        return $manquants;
    }

    public function isComplete(): bool
    {
        return count($this->getChampsManquants()) === 0;
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function cycleIntervention()
    {
        return $this->belongsTo(CycleIntervention::class, 'cycle_id');
    }
}
