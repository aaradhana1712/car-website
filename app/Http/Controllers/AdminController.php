<?php
namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'listings' => Car::count(),
            'pending' => Car::where('status', 'pending')->count(),
        ];
        $listings = Car::where('status', 'pending')->with('user')->get();
        return view('admin.dashboard', compact('stats', 'listings'));
    }

    public function approveListing(Car $car)
    {
        $car->update(['status' => 'active']);
        return back()->with('success', 'Car approved.');
    }

    public function rejectListing(Car $car)
    {
        foreach ($car->photos as $photo) {
            Storage::disk('public')->delete($photo->url);
            $photo->delete();
        }
        $car->delete();
        return back()->with('success', 'Car rejected.');
    }
    
}
