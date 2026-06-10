<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Atlas;
use App\Models\Categorie;
use App\Models\CycleIntervention;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PersonnelController extends Controller
{
    public function show(string $email): JsonResponse
    {
        $personnel = Personnel::where('addMail', $email)->first();

        if (!$personnel) {
            return response()->json([
                'success' => false,
                'message' => 'Enseignant non trouvé',
            ], 404);
        }

        $personnelArray = $personnel->toArray();
        $personnelArray['categorie_id'] = (string) $personnel->categorie_id;
        $personnelArray['cycle_id']     = (string) $personnel->cycle_id;
        $personnelArray['id_atlas']     = (string) $personnel->id_atlas;

        try {
            $atlas = Atlas::find($personnel->id_atlas);
        } catch (\Throwable $e) {
            $atlas = null;
        }
        $categorie = Categorie::find($personnel->categorie_id);
        $cycle     = CycleIntervention::find($personnel->cycle_id);

        $personnelArray['libelle_atlas']     = $atlas     ? $atlas->libelle_structure : '';
        $personnelArray['libelle_categorie'] = $categorie ? $categorie->typeCategorie : '';
        $personnelArray['libelle_cycle']     = $cycle     ? $cycle->typeCycle         : '';

        return response()->json([
            'success'          => true,
            'personnel'        => $personnelArray,
            'champs_manquants' => $personnel->getChampsManquants(),
            'is_complete'      => $personnel->isComplete(),
        ]);
    }

    public function update(Request $request, string $email): JsonResponse
    {
        $personnel = Personnel::where('addMail', $email)->first();

        if (!$personnel) {
            return response()->json([
                'success' => false,
                'message' => 'Enseignant non trouvé',
            ], 404);
        }

        $validated = $request->validate([
            'prenom'             => 'sometimes|string',
            'nom'                => 'sometimes|string',
            'dateNaissance'      => 'sometimes|string',
            'lieuNaissance'      => 'sometimes|string',
            'sexe'               => 'sometimes|string|in:H,F',
            'indicatifPays'      => 'sometimes|string',
            'numTel'             => 'sometimes|string',
            'numW'               => 'sometimes|string',
            'nationalite'        => 'sometimes|string',
            'diplome'            => 'sometimes|string',
            'certificat'         => 'sometimes|string',
            'categorie_id'       => 'sometimes|string',
            'cycle_id'           => 'sometimes|string',
            'id_atlas'           => 'sometimes|string',
            'zone_residence'     => 'sometimes|string|in:Péri urbaine,Rurale,Urbaine',
            'situation_handicap' => 'sometimes|string|in:Aucun,Auditif,Autre,Moteur',
        ]);

        $personnel->update($validated);

        if ($personnel->isComplete()) {
            $personnel->update([
                'formulaire_complete' => true,
                'completed_at'        => now(),
            ]);
        }

        return response()->json([
            'success'          => true,
            'message'          => 'Données sauvegardées avec succès',
            'personnel'        => $personnel->fresh(),
            'champs_manquants' => $personnel->fresh()->getChampsManquants(),
            'is_complete'      => $personnel->fresh()->isComplete(),
        ]);
    }
}
