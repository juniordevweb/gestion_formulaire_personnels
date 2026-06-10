<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\JsonResponse;

class CategorieController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Categorie::all()->map(function ($item) {
            $arr = $item->toArray();
            $arr['_id'] = (string) $item->_id;
            return $arr;
        });

        return response()->json([
            'success'    => true,
            'categories' => $categories,
            'total'      => count($categories),
        ]);
    }
}