<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// ✅ fichier à la racine du projet
$jsonFile = $argv[1] ?? __DIR__ . '/../formulaire.atlass.json';

if (!is_file($jsonFile)) {
    die("Fichier introuvable : {$jsonFile}\n");
}

$content = file_get_contents($jsonFile);
$data = json_decode($content, true);

if (!is_array($data)) {
    die("JSON invalide\n");
}

$total = 0;

foreach ($data as $row) {

    DB::table('atlas')->updateOrInsert(
        [
            'id_atlas' => (int) ($row['id_atlas'] ?? 0),
        ],
        [
            'libelle_structure' => $row['libelle_structure'] ?? null,
            'id_parent_atlas' => !empty($row['id_parent_atlas'])
                ? (int) $row['id_parent_atlas']
                : null,
            'id_hierarchie' => !empty($row['id_hierarchie'])
                ? (int) $row['id_hierarchie']
                : null,
            'libelle_hierarchie' => $row['libelle_hierarchie'] ?? null,

            'created_at' => isset($row['created_at']['$date'])
                ? date('Y-m-d H:i:s', strtotime($row['created_at']['$date']))
                : now(),

            'updated_at' => isset($row['updated_at']['$date'])
                ? date('Y-m-d H:i:s', strtotime($row['updated_at']['$date']))
                : now(),
        ]
    );

    $total++;
}

echo "Import terminé.\n";
echo "Atlas importés : {$total}\n";