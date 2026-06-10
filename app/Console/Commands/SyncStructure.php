<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Structure;

class SyncStructure extends Command
{
    protected $signature   = 'app:sync-structure';
    protected $description = 'Transfère les structures depuis MySQL vers MongoDB';

    public function handle()
    {
        $this->info('Connexion à MySQL...');

        // Lire les données depuis MySQL
        try {
            $structures = DB::connection('mysql_temp')
                ->table('structure')
                ->get();
        } catch (\Exception $e) {
            $this->error('Erreur de connexion MySQL : ' . $e->getMessage());
            return;
        }

        if ($structures->isEmpty()) {
            $this->warn('Aucune donnée trouvée dans la table structure.');
            return;
        }

        $this->info($structures->count() . ' entrées trouvées. Transfert vers MongoDB...');

        // Vider la collection MongoDB avant d'importer
        Structure::truncate();

        // Insérer par lots de 500 pour les performances
        $structures->chunk(500)->each(function ($chunk) {
            $data = array_values($chunk->map(function ($row) {
                return [
                    'code_str'            => $row->code_str,
                    'sigle_str'           => $row->sigle_str,
                    'libelle_structure'   => $row->libelle_structure,
                    'email_str'           => $row->email_str,
                    'etat_str'            => $row->etat_str,
                    'id_type_structure'   => $row->id_type_structure,
                    'code_ia'             => $row->code_ia,
                    'code_ief'            => $row->code_ief,
                    'code_commune'        => $row->code_commune,
                    'categorie_structure' => $row->categorie_structure,
                    'libelle_ia'          => $row->libelle_ia,
                    'libelle_ief'         => $row->libelle_ief,
                    'libelle_commune'     => $row->libelle_commune,
                    'cycle'               => $row->cycle,
                    'id_cycle'            => $row->id_cycle,
                    'date_modification'   => $row->date_modification,
                    'code_str_parent'     => $row->code_str_parent,
                ];
            })->toArray());

            Structure::insert($data);
        });

        $this->info('Transfert terminé avec succès !');
    }
}