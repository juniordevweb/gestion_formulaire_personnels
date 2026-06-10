<?php

namespace App\Http\Controllers;

use App\Models\Atlas;
use App\Models\Structure;
use Illuminate\Http\JsonResponse;
use Throwable;

class AtlasController extends Controller
{
    public function getAtlas(): JsonResponse
    {
        try {
            $atlas = Atlas::all()->map(function ($item) {
                $arr = $item->toArray();
                $arr['_id'] = (string) $item->_id;
                return $arr;
            });
        } catch (Throwable $e) {
            $atlas = collect();
        }

        return response()->json([
            'success' => true,
            'atlas'   => $atlas,
            'total'   => count($atlas),
        ]);
    }

    public function getStructures(): JsonResponse
    {
        $structures = Structure::all()->map(function ($item) {
            $arr = $item->toArray();
            $arr['_id'] = (string) $item->_id;
            return $arr;
        });

        return response()->json([
            'success'    => true,
            'structures' => $structures,
            'total'      => count($structures),
        ]);
    }
}
