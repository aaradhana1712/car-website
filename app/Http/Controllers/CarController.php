<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use App\Models\CarCategory;
use App\Models\CarPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::active();
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->brand_id) {
            $query->where('brand_id', $request->brand_id);
        }
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->fuel_type) {
            $query->where('fuel_type', $request->fuel_type);
        }
        if ($request->year_from) {
            $query->where('year', '>=', $request->year_from);
        }
        if ($request->year_to) {
            $query->where('year', '<=', $request->year_to);
        }
        if ($request->location) {
            $query->where('location', $request->location);
        }
        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }
        $cars = $query->with(['photos', 'user'])->paginate(12);
        $categories = CarCategory::all();
        $brands = Brand::all();
        $featured = Car::featured()->with(['photos', 'user'])->take(10)->get();
        $latest = Car::active()->with(['photos', 'user'])->latest()->take(10)->get();
        return view('cars.index', compact('cars', 'categories', 'brands', 'featured', 'latest'));
    }

    public function show(Car $car)
    {
        $car->increment('views');
        $userCars = $car->user->cars()->active()->where('id', '!=', $car->id)->take(4)->get();
        return view('cars.show', compact('car', 'userCars'));
    }

    public function create()
    {
        $categories = CarCategory::all();
        $brands = Brand::all();
        return view('dashboard.cars.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:car_categories,id',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:'.(date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:ETB,USD',
            'fuel_type' => 'nullable|in:Benzine,Diesel,Electric,Hybrid',
            'transmission_type' => 'nullable|in:Manual,Automatic',
            'condition' => 'nullable|in:New,Used',
            'location' => 'nullable|string|max:255',
            'mileage' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $car = auth()->user()->cars()->create($request->only([
            'title', 'brand_id', 'category_id', 'model', 'year', 'price', 'currency',
            'fuel_type', 'transmission_type', 'condition', 'location', 'mileage', 'description'
        ]));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('cars/photos', 'public');
                CarPhoto::create([
                    'car_id' => $car->id,
                    'url' => $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Car posted successfully.');
    }

    public function edit(Car $car)
    {
        $this->authorize('update', $car);
        $categories = CarCategory::all();
        $brands = Brand::all();
        return view('dashboard.cars.edit', compact('car', 'categories', 'brands'));
    }

    public function update(Request $request, Car $car)
    {
        $this->authorize('update', $car);
        $request->validate([
            'title' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:car_categories,id',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:'.(date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:ETB,USD',
            'fuel_type' => 'nullable|in:Benzine,Diesel,Electric,Hybrid',
            'transmission_type' => 'nullable|in:Manual,Automatic',
            'condition' => 'nullable|in:New,Used',
            'location' => 'nullable|string|max:255',
            'mileage' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $car->update($request->only([
            'title', 'brand_id', 'category_id', 'model', 'year', 'price', 'currency',
            'fuel_type', 'transmission_type', 'condition', 'location', 'mileage', 'description'
        ]));

        if ($request->hasFile('photos')) {
            foreach ($car->photos as $photo) {
                Storage::disk('public')->delete($photo->url);
                $photo->delete();
            }
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('cars/photos', 'public');
                CarPhoto::create([
                    'car_id' => $car->id,
                    'url' => $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Car updated.');
    }

    public function destroy(Car $car)
    {
        $this->authorize('delete', $car);
        foreach ($car->photos as $photo) {
            Storage::disk('public')->delete($photo->url);
            $photo->delete();
        }
        $car->delete();
        return redirect()->route('dashboard')->with('success', 'Car deleted.');
    }
}