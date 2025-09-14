<?php
namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cars = auth()->user()->cars()->with('photos')->get();
        return view('dashboard.index', compact('cars'));
    }
}