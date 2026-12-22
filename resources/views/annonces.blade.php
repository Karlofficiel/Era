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

        <section class="bloc">
            <form id="form-annonces">
                <label class="large">Titre <input name="titre" required></label>
                <label class="large">Communiqué <textarea name="message" rows="5" required></textarea></label>
                <label class="large case"><input type="checkbox" name="notifier" checked> Notifier les étudiants</label>
                <button type="submit">Publier l’annonce</button>
            </form>
        </section>

        <section class="bloc">
            <h2>Annonces publiées</h2>
            <p id="vide-annonces">Aucune annonce pour le moment.</p>
            <ul id="liste-annonces"></ul>
        </section>
    </main>

    <script src="{{ asset('js/annonces.js') }}" defer></script>
</body>
</html>