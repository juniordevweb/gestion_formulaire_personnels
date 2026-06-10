<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Atlas;

class SyncAtlas extends Command
{
    // Nom de la commande à taper dans le terminal
    protected $signature = 'sync:atlas';

    // Description visible dans "php artisan list"
    protected $description = 'Importe toutes les zones géographiques depuis l\'API Atlas';

    public function handle()
    {
        $this->info('Connexion à l\'API Atlas...');

        // Récupération de l'URL depuis config/services.php
        // (qui lui-même lit le .env — bonne pratique)
        $baseUrl = config('services.codeco.base_url');

        // Appel de l'API
        $response = Http::withOptions([
            'verify' => storage_path('cacert.pem')
        ])->get($baseUrl . '/get-atlas');

        // Vérifier que l'API a bien répondu (code HTTP 200)
        if (!$response->successful()) {
            $this->error('Impossible de joindre l\'API. Vérifiez votre connexion.');
            return;
        }

        $data = $response->json();

        // Vérifier que l'API retourne un succès dans son propre code métier
        if (!isset($data['code']) || $data['code'] !== '0') {
            $this->error('L\'API a retourné une erreur : ' . ($data['msg'] ?? 'inconnue'));
            return;
        }

        $structures = $data['structures'];

        // Vérifier que la liste n'est pas vide
        if (empty($structures)) {
            $this->warn('L\'API n\'a retourné aucune donnée.');
            return;
        }

        $this->info(count($structures) . ' entrées trouvées. Insertion en cours...');

        // Vider la collection avant d'importer
        // Évite les doublons si on relance la commande plus tard
        Atlas::truncate();

        // Parcourir chaque entrée retournée par l'API et l'insérer dans MongoDB
        foreach ($structures as $item) {
            Atlas::create([
                'id_atlas'           => $item['id_atlas'],
                'libelle_structure'  => $item['libelle_structure'],
                'id_parent_atlas'    => $item['id_parent_atlas'],   
                'id_hierarchie'      => $item['id_hierarchie'],
                'libelle_hierarchie' => $item['libelle_hierarchie'],
            ]);
        }

      
        $this->info(count($structures) . ' zones géographiques importées avec succès !');
    }
}