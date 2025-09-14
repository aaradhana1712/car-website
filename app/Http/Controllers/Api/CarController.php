<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with('user:id,name,user_type')->approved();
        
        if ($request->brand) {
            $query->where('brand', $request->brand);
        }
        
        if ($request->category) {
            $query->where('category', $request->category);
        }
        
        $cars = $query->paginate($request->per_page ?? 12);
        
        return response()->json(['success' => true, 'data' => $cars]);
    }
    
    public function show($id)
    {
        $car = Car::with('user')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $car]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string',
            'brand' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1990',
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'location' => 'required|string',
            'fuel_type' => 'required|in:petrol,diesel,cng,electric,hybrid',
            'transmission_type' => 'required|in:manual,automatic',
            'condition' => 'required|in:new,used',
            'description' => 'required|string',
        ]);
        
        $validated['user_id'] = auth()->id();
        $car = Car::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Car posted successfully!',
            'data' => $car
        ], 201);
    }
}