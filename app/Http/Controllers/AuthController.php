<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $korisnik = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'klijent',
        ]);

        $token = $korisnik->createToken('api-token')->plainTextToken;

        return response()->json([
            'poruka'   => 'Registracija uspješna!',
            'korisnik' => $korisnik,
            'token'    => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $korisnik = User::where('email', $request->email)->first();

        if (!$korisnik || !Hash::check($request->password, $korisnik->password)) {
            return response()->json(['poruka' => 'Pogrešni podaci!'], 401);
        }

        $token = $korisnik->createToken('api-token')->plainTextToken;

        return response()->json([
            'poruka'   => 'Prijava uspješna!',
            'korisnik' => $korisnik,
            'token'    => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['poruka' => 'Odjava uspješna!']);
    }
}