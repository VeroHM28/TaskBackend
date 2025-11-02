<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    public function register(Request $request){
        $validated = $request ->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password'=> 'required|min:6'
        ]);

        $user = User::create ([
            'name' => $validated['name'],
            'email'=> $validated['email'],
            'password'=> bcrypt($validated['password'])
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['user'=> $user, 'token'=> $token]);
    }

    public function login(Request $request){
        $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);
        $user = User::where('email', $validated['email'])->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            throw ValidationException::withMessages(['email' => ['Credenciales incorrectas']]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $user]);
        
    }


    public function logout(Request $request){
        $request ->user()->tokens()->delete();
        return response()->json(['message'=> 'Sesion cerrada']);
    }
}
