<?php

namespace Database\Seeders;

use App\Models\CycleIntervention;
use App\Enums\TypeCycle;
use Illuminate\Database\Seeder;

class CycleInterventionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (TypeCycle::cases() as $index => $type) {
            CycleIntervention::create([
                'idCycle'   => $index + 1,
                'typeCycle' => $type->value,
            ]);
        }
    }
}