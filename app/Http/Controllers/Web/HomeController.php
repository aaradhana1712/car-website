<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Support\Facades\Auth;
use App\Models\CarType;

class HomeController extends Controller
{
    public function index()
{
    $carTypes = CarType::all(); // Fetch all car types

    if (Auth::check()) {
        $user = Auth::user();
        if ($user->seller_type !== 'private') {
            return redirect()->route('dashboard'); // Non-private users go to dashboard
        }
    }

    return view('home', compact('carTypes')); // Pass to home.blade.php
}
}