<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Personnel;
use App\Models\Categorie;
use App\Models\CycleIntervention;
use App\Models\Structure;
use App\Models\Atlas;

class ImportPersonnelExcel extends Command
{
    protected $signature = 'import:personnel {file}';
    protected $description = 'Importe les personnels depuis un fichier CSV vers MongoDB';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("Fichier introuvable : $file");
            return;
        }

        $this->info('Lecture du fichier CSV...');

        $handle = fopen($file, 'r');
        $headers = fgetcsv($handle, 0, ';');
        $headers[0] = preg_replace('/\x{FEFF}/u', '', $headers[0]);
        $headers = array_map('trim', $headers);

        $count = 0;
        while (($row = fgetcsv($handle, 0, ';')) !== false) {

            if (count($row) !== count($headers)) {
                continue;
            }

            $data = array_combine($headers, $row);

            if (empty($data['Adresse email'])) {
                continue;
            }

                // Récupérer la catégorie
        $categorie = Categorie::whereRaw([
            'typeCategorie' => [
                '$regex'   => '^' . preg_quote(trim($data['Catégorie']), '/') . '$',
                '$options' => 'i'
            ]
        ])->first();

        // Récupérer le cycle
        $cycle = CycleIntervention::whereRaw([
            'typeCycle' => [
                '$regex'   => '^' . preg_quote(trim($data["Cycle  d'intervention"]), '/') . '$',
                '$options' => 'i'
            ]
        ])->first();

        // Récupérer la structure
        $structure = Structure::whereRaw([
            'libelle_structure' => [
                '$regex'   => '^' . preg_quote(trim($data['Structure de rattachement']), '/') . '$',
                '$options' => 'i'
            ]
        ])->first();

        // Récupérer l'atlas
        $atlas = Atlas::whereRaw([
            'libelle_structure' => [
                '$regex'   => '^' . preg_quote(trim($data['Region de résidence']), '/') . '$',
                '$options' => 'i'
            ]
        ])->first();

            Personnel::updateOrCreate(
                ['addMail' => trim($data['Adresse email'])],
                [
                    'prenom'              => !empty($data['Prénom']) ? trim($data['Prénom']) : null,
                    'nom'                 => !empty($data['Nom']) ? trim($data['Nom']) : null,
                    'dateNaissance'       => !empty($data['Date de naissance (DD/MM/YYYY)']) ? trim($data['Date de naissance (DD/MM/YYYY)']) : null,
                    'lieuNaissance'       => !empty($data['Lieu de naissance']) ? trim($data['Lieu de naissance']) : null,
                    'sexe'                => !empty($data['Sexe']) ? trim($data['Sexe']) : null,
                    'indicatifPays'       => !empty($data['Indicatif pays']) ? trim($data['Indicatif pays']) : null,
                    'numTel'              => !empty($data['Numéro de téléphone']) ? trim($data['Numéro de téléphone']) : null,
                    'numW'                => !empty($data['Numéro Whatsapp']) ? trim($data['Numéro Whatsapp']) : null,
                    'nationalite'         => !empty($data['Nationalité']) ? trim($data['Nationalité']) : null,
                    'diplome'             => !empty($data['Diplôme le plus élevé obtenu']) ? trim($data['Diplôme le plus élevé obtenu']) : null,
                    'certificat'          => !empty($data['Certificat']) ? trim($data['Certificat']) : null,
                    'categorie_id'        => $categorie ? $categorie->id : null,
                    'cycle_id'            => $cycle ? $cycle->id : null,
                    'id_structure'        => $structure ? $structure->id : null,
                    'id_atlas'            => $atlas ? $atlas->id : null,
                    'formulaire_complete' => false,
                ]
            );
            $count++;
        }

        fclose($handle);

        $this->info(" Import terminé ! $count personnels insérés dans MongoDB.");
    }
}