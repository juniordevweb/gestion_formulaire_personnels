<?php

namespace App\Http\Controllers;

use App\Models\CycleIntervention;
use Illuminate\Http\JsonResponse;

class CycleInterventionController extends Controller
{
    public function index(): JsonResponse
    {
        $cycles = CycleIntervention::all()->map(function ($item) {
            $arr = $item->toArray();
            $arr['_id'] = (string) $item->_id;
            return $arr;
        });

        return response()->json([
            'success' => true,
            'cycles'  => $cycles,
            'total'   => count($cycles),
        ]);
    }
}