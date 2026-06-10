<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Enums\TypeCategorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        foreach (TypeCategorie::cases() as $index => $type) {
            Categorie::create([
                'idCategorie'   => $index + 1,
                'typeCategorie' => $type->value,
            ]);
        }
    }
}