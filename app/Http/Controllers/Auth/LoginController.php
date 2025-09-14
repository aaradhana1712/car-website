<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest; // Import for validation (अगर custom नहीं, तो Request use करें)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Show login form
    // public function showLoginForm()
    // {
    //     return view('auth.login');
    // }
   public function showLoginForm()
{
    
    return view('home'); // ab login request home.blade kholega
}
    // Handle login with role-based redirect
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Role-based redirect
            $user = Auth::user();
            $nonPrivateTypes = ['broker', 'dealership', 'import_export', 'agent']; // All non-private
            if (in_array($user->seller_type ?? 'private', $nonPrivateTypes)) {
                return redirect()->intended('/dashboard'); // Broker/Dealer types को dashboard
            }

            return redirect()->intended('/'); // Private को home/intended
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
}
// {
//     public function showLoginForm()
//     {
//         return view('auth.login');
//     }

//     public function login(Request $request)
//     {
//         $credentials = $request->validate([
//             'email' => 'required|email',
//             'password' => 'required',
//         ]);

//         if (Auth::attempt($credentials)) {
//             $request->session()->regenerate();
//             return redirect()->intended('/dashboard');
//         }

//         return back()->withErrors([
//             'email' => 'The provided credentials do not match our records.',
//         ]);
//     }
// }

   