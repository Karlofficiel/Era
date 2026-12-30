<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActiviteController extends Controller
{
    public function index()
    {
        return $this->page(new Activite());
    }

    public function edit(Activite $activite)
    {
        return $this->page($activite);
    }

    public function store(Request $request)
    {
        return $this->enregistrer($request, new Activite(), 'Activité créée.');
    }

    public function update(Request $request, Activite $activite)
    {
        return $this->enregistrer($request, $activite, 'Activité modifiée.');
    }

    public function destroy(Activite $activite)
    {
        if ($activite->affiche) {
            Storage::disk('public')->delete($activite->affiche);
        }
        $activite->delete();

        return redirect()->route('activites.index')->with('message', 'Activité supprimée.');
    }

    private function page(Activite $activite)
    {
        return view('activites', [
            'activite'  => $activite,
            'activites' => Activite::orderByDesc('date')->orderByDesc('id')->paginate(5),
        ]);
    }

    private function enregistrer(Request $request, Activite $activite, string $message)
    {
        $donnees = $request->validate([
            'nom'         => ['required', 'string', 'max:255'],
            'lieu'        => ['required', 'string', 'max:255'],
            'date'        => ['required', 'date'],
            'heure'       => ['required', 'date_format:H:i'],
            'description' => ['required', 'string'],
            'affiche'     => ['nullable', 'image', 'max:2048'],
        ]);

        unset($donnees['affiche']);

        if ($request->hasFile('affiche')) {
            if ($activite->affiche) {
                Storage::disk('public')->delete($activite->affiche);
            }
            $donnees['affiche'] = $request->file('affiche')->store('affiches', 'public');
        }

        $activite->fill($donnees)->save();

        return redirect()->route('activites.index')->with('message', $message);
    }
}