<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index()
    {
        return $this->page(new Annonce());
    }

    public function edit(Annonce $annonce)
    {
        return $this->page($annonce);
    }

    public function store(Request $request)
    {
        return $this->enregistrer($request, new Annonce(), 'Annonce publiée.');
    }

    public function update(Request $request, Annonce $annonce)
    {
        return $this->enregistrer($request, $annonce, 'Annonce modifiée.');
    }

    public function destroy(Annonce $annonce)
    {
        $annonce->delete();

        return redirect()->route('annonces.index')->with('message', 'Annonce supprimée.');
    }

    private function page(Annonce $annonce)
    {
        return view('annonces', [
            'annonce'  => $annonce,
            'annonces' => Annonce::latest()->orderByDesc('id')->paginate(5),
        ]);
    }

    private function enregistrer(Request $request, Annonce $annonce, string $succes)
    {
        $donnees = $request->validate([
            'titre'   => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        // Une case décochée n'est pas envoyée : boolean() donne alors false.
        $donnees['notifier'] = $request->boolean('notifier');

        $annonce->fill($donnees)->save();

        return redirect()->route('annonces.index')->with('message', $succes);
    }
}
