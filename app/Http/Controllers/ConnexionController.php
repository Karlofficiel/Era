<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConnexionController extends Controller
{
    public function connecter(Request $request)
    {
        $donnees = $request->validate([
            'mat' => ['required'],
            'password' => ['required'],
            'niveau' => ['required', 'in:3,4'],
        ]);

        $ok = Auth::attempt([
            'matricule' => strtoupper(trim($donnees['mat'])),
            'password' => $donnees['password'],
        ], $request->boolean('remember'));

        // L'admin choisit n'importe quel niveau, les étudiants le leur
        if ($ok && Auth::user()->role->nom !== 'admin' && Auth::user()->niveau != $donnees['niveau']) {
            Auth::logout();
            $ok = false;
        }

        if (! $ok) {
            return back()->withErrors(['mat' => 'Identifiants incorrects.'])->onlyInput('mat');
        }

        $request->session()->regenerate();

        return redirect(Auth::user()->role->nom === 'admin' ? '/vue' : '/profil');
    }
}