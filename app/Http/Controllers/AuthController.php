<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string'
        ], [
            'name.required' => 'Campi vuoti',
            'name.unique' => 'Nome già in uso',
            'email.required' => 'Campi vuoti',
            'email.unique' => 'Email già in uso',
            'password.required' => 'Campi vuoti'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Crea il token della sessione
        $token = $user->createToken('apiAuth')->plainTextToken;

        // Ritornare una risposta json di avvenuta registrazione
        return response()->json([
            'message' => 'Registrazione completata',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ], [
            'email.required' => 'Campi vuoti',
            'password.required' => 'Campi vuoti'
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {

            return response()->json([
                'message' => 'Credenziali non valide'
            ], 401);
        }

        $user = Auth::user();

        // Crea il token della sessione
        $token = $user->createToken('apiAuth')->plainTextToken;

        // Ritornare una risposta json di avvenuta registrazione
        return response()->json([
            'message' => 'Accesso effettuato',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        // Cancella il token della sessione
        $request->user()->tokens()->delete();


        // Ritornare una risposta json per logout
        return response()->json([
            'message' => 'Disconnessione effettuata'
        ]);
    }

    // Recuperare dati dell'utente autenticato
    public function user(Request $request)
    {

        return response()->json($request->user());
    }
}
