<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activités</title>
    <link rel="stylesheet" href="{{ asset('css/activites.css') }}">
</head>
<body>
    @include('sidebar')

    <main class="page-activites">
        <h1>Activités</h1>
        <p class="sous-titre">Créez une activité et ajoutez son affiche.</p>

        @if (session('message'))
            <p>{{ session('message') }}</p>
        @endif

        @foreach ($errors->all() as $erreur)
            <p style="color:#c0392b">{{ $erreur }}</p>
        @endforeach

        <section class="bloc">
            <form id="form-activites" method="post" enctype="multipart/form-data"
                  action="{{ $activite->exists ? route('activites.update', $activite) : route('activites.store') }}">
                @csrf
                @if ($activite->exists) @method('PUT') @endif

                <label>Nom de l’activité <input name="nom" value="{{ old('nom', $activite->nom) }}" required></label>
                <label>Lieu <input name="lieu" value="{{ old('lieu', $activite->lieu) }}" required></label>
                <label>Date <input type="date" name="date" value="{{ old('date', $activite->date?->format('Y-m-d')) }}" required></label>
                <label>Heure <input type="time" name="heure" value="{{ old('heure', substr($activite->heure ?? '', 0, 5)) }}" required></label>
                <label class="large">Description <textarea name="description" rows="4" required>{{ old('description', $activite->description) }}</textarea></label>
                <label class="large">Affiche <input type="file" name="affiche" accept="image/*"></label>

                <button type="submit">{{ $activite->exists ? 'Enregistrer les modifications' : 'Créer l’activité' }}</button>
                @if ($activite->exists) <a class="btn btn-clair" href="{{ route('activites.index') }}">Annuler</a> @endif
            </form>
        </section>

        <section class="bloc">
            <h2>Activités créées</h2>

            <ul id="liste-activites">
                @forelse ($activites as $a)
                    <li>
                        @if ($a->affiche)
                            <img src="{{ asset('storage/'.$a->affiche) }}" alt="Affiche de {{ $a->nom }}" width="120">
                        @endif
                        <strong>{{ $a->nom }}</strong>
                        <p>{{ $a->lieu }} — {{ $a->date->format('d/m/Y') }} à {{ substr($a->heure, 0, 5) }}</p>
                        <p>{{ $a->description }}</p>

                        <div class="actions">
                            <a class="btn btn-clair" href="{{ route('activites.edit', $a) }}">Modifier</a>
                            <button type="button" class="btn btn-rouge" data-form="supprimer-{{ $a->id }}">Supprimer</button>
                        </div>

                        <form id="supprimer-{{ $a->id }}" method="post" action="{{ route('activites.destroy', $a) }}">
                            @csrf
                            @method('DELETE')
                        </form>
                    </li>
                @empty
                    <li id="vide-activites">Aucune activité pour le moment.</li>
                @endforelse
            </ul>

            @if ($activites->hasPages())
                <nav>
                    @if ($activites->previousPageUrl()) <a href="{{ $activites->previousPageUrl() }}">← Précédent</a> @endif
                    <span>Page {{ $activites->currentPage() }} sur {{ $activites->lastPage() }}</span>
                    @if ($activites->nextPageUrl()) <a href="{{ $activites->nextPageUrl() }}">Suivant →</a> @endif
                </nav>
            @endif
        </section>
        <dialog id="dialog-suppression">
            <p>Voulez-vous vraiment supprimer cette activité ?</p>
            <div class="actions">
                <button type="button" class="btn btn-clair" id="annuler-suppression">Annuler</button>
                <button type="submit" class="btn btn-rouge" id="confirmer-suppression">Oui, supprimer</button>
            </div>
        </dialog>
    </main>

    <script src="{{ asset('js/activites.js') }}"></script>
</body>
</html>