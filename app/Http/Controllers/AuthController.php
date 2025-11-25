<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Enregistrement (optionnel si tu crées les users manuellement ou via seeder)
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'api_token' => Str::random(60),
        ]);

        return response()->json(['token' => $user->api_token, 'user' => $user], 201);
    }

    // Connexion avec uniquement l'email
    // app/Http/Controllers/AuthController.php

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|string|email',
    ]);

    // Cherche l'utilisateur par email
    $user = User::where('email', $request->email)->first();

    // S'il n'existe pas, on le crée
    if (!$user) {
        // Crée un nom d'utilisateur à partir de l'email
        $name = explode('@', $request->email)[0];
        $user = User::create([
            'name' => $name, // Utilise le nom généré
            'email' => $request->email,
            'api_token' => Str::random(60),
        ]);
    } else {
        // Si l'utilisateur existe, on génère simplement un nouveau token
        $user->api_token = Str::random(60);
        $user->save();
    }

    // Retourne le token
    return response()->json(['token' => $user->api_token, 'user' => $user]);
}
}