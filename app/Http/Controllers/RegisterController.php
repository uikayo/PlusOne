<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
     public function registerPage()
    {
        return view('registerPage');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'DoB' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'DoB' => $request->DoB,
            'gender' => $request->gender,
            'streak' => 0,
        ]);

        Auth::login($user);

        
        return redirect()->route('menuPage')->with('success', 'Registration successful! Welcome to the app.');

     }

    
}
