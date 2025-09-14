<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarType;

class CarTypeController extends Controller
{
    public function index()
    {
        // Return only id, type, key as per your spec
        $carTypes = CarType::all(['id', 'type', 'key']);
        return response()->json($carTypes);
    }
}