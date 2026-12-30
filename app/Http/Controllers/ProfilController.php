<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('profil', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $donnees = $request->validate([
            'mot_de_passe_actuel' => ['nullable', 'required_with:password', 'current_password'],
            'password'  => ['nullable', 'confirmed', 'min:8', 'different:mot_de_passe_actuel',
                            Rule::notIn([$user->matricule, strtolower($user->matricule)])],
            'telephone' => ['nullable', 'string', 'max:30'],
            'email'     => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'bio'       => ['nullable', 'string', 'max:255'],
            'localisation' => ['nullable', 'string', 'max:255'],
            'photo'     => ['nullable', 'image', 'max:4096'],
        ], [
            'mot_de_passe_actuel.required_with' => 'Saisissez votre mot de passe actuel.',
            'mot_de_passe_actuel.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.confirmed' => 'Les deux nouveaux mots de passe sont différents.',
            'password.min' => 'Le mot de passe doit avoir au moins 8 caractères.',
            'password.different' => 'Choisissez un mot de passe différent de l’actuel.',
            'password.not_in' => 'Le mot de passe ne doit pas être votre matricule.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'photo.max' => 'La photo ne doit pas dépasser 4 Mo.',
        ]);

        $user->forceFill([
            'telephone'    => $donnees['telephone'] ?? null,
            'email'        => $donnees['email'] ?? null,
            'bio'          => $donnees['bio'] ?? null,
            'localisation' => $donnees['localisation'] ?? null,
        ]);

        if (! empty($donnees['password'])) {
            $user->forceFill([
                'password' => Hash::make($donnees['password']),
                'password_changed_at' => now(),
            ]);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('photos', 'public');
        }

        $user->save();

        return redirect('/profil')->with('message', 'Profil enregistré.');
    }
}