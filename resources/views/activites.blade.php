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

        <section class="bloc">
            <form id="form-activites">
                <label>Nom de l’activité <input name="nom" required></label>
                <label>Lieu <input name="lieu" required></label>
                <label>Date <input type="date" name="date" required></label>
                <label>Heure <input type="time" name="heure" required></label>
                <label class="large">Description <textarea name="description" rows="4" required></textarea></label>
                <label class="large">Affiche <input type="file" name="affiche" accept="image/*"></label>
                <button type="submit">Créer l’activité</button>
            </form>
        </section>

        <section class="bloc">
            <h2>Activités créées</h2>
            <p id="vide-activites">Aucune activité pour le moment.</p>
            <ul id="liste-activites"></ul>
        </section>
    </main>

    <script src="{{ asset('js/activites.js') }}" defer></script>
</body>
</html>