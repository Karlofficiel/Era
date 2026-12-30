<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Annonces</title>
    <link rel="stylesheet" href="{{ asset('css/annonces.css') }}">
</head>
<body>
    @include('sidebar')

    <main class="page-annonces">
        <h1>Annonces</h1>
        <p class="sous-titre">Publiez un communiqué pour les étudiants.</p>

        @if (session('message'))
            <p>{{ session('message') }}</p>
        @endif

        @foreach ($errors->all() as $erreur)
            <p style="color:#c0392b">{{ $erreur }}</p>
        @endforeach

        <section class="bloc">
            <form id="form-annonces" method="post"
                  action="{{ $annonce->exists ? route('annonces.update', $annonce) : route('annonces.store') }}">
                @csrf
                @if ($annonce->exists) @method('PUT') @endif

                <label class="large">Titre <input name="titre" value="{{ old('titre', $annonce->titre) }}" required></label>
                <label class="large">Communiqué <textarea name="message" rows="5" required>{{ old('message', $annonce->message) }}</textarea></label>
                <label class="large case"><input type="checkbox" name="notifier" value="1"
                    @checked($errors->any() ? old('notifier') : ($annonce->exists ? $annonce->notifier : true))> Notifier les étudiants</label>

                <button type="submit">{{ $annonce->exists ? 'Enregistrer les modifications' : 'Publier l’annonce' }}</button>
                @if ($annonce->exists) <a class="btn btn-clair" href="{{ route('annonces.index') }}">Annuler</a> @endif
            </form>
        </section>

        <section class="bloc">
            <h2>Annonces publiées</h2>

            <ul id="liste-annonces">
                @forelse ($annonces as $a)
                    <li>
                        <strong>{{ $a->titre }}</strong>
                        <p>Publiée le {{ $a->created_at->format('d/m/Y') }}</p>
                        <p>{!! nl2br(e($a->message)) !!}</p>

                        <div class="actions">
                            <a class="btn btn-clair" href="{{ route('annonces.edit', $a) }}">Modifier</a>
                            <button type="button" class="btn btn-rouge" data-form="supprimer-{{ $a->id }}">Supprimer</button>
                        </div>

                        <form id="supprimer-{{ $a->id }}" method="post" action="{{ route('annonces.destroy', $a) }}">
                            @csrf
                            @method('DELETE')
                        </form>
                    </li>
                @empty
                    <li id="vide-annonces">Aucune annonce pour le moment.</li>
                @endforelse
            </ul>

            @if ($annonces->hasPages())
                <nav class="actions">
                    @if ($annonces->previousPageUrl()) <a class="btn btn-clair" href="{{ $annonces->previousPageUrl() }}">← Précédent</a> @endif
                    <span>Page {{ $annonces->currentPage() }} sur {{ $annonces->lastPage() }}</span>
                    @if ($annonces->nextPageUrl()) <a class="btn btn-clair" href="{{ $annonces->nextPageUrl() }}">Suivant →</a> @endif
                </nav>
            @endif
        </section>

        <dialog id="dialog-suppression">
            <p>Voulez-vous vraiment supprimer cette annonce ?</p>
            <div class="actions">
                <button type="button" class="btn btn-clair" id="annuler-suppression">Annuler</button>
                <button type="submit" class="btn btn-rouge" id="confirmer-suppression">Oui, supprimer</button>
            </div>
        </dialog>
    </main>

    <script src="{{ asset('js/annonces.js') }}"></script>
</body>
</html>