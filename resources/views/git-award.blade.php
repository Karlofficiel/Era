<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Git Award</title>
    <link rel="stylesheet" href="{{ asset('css/git-award.css') }}">
</head>
<body>
    @include('sidebar')

    <main class="page-parametres page-award">
        <h1>Git Award</h1>
        <p id="message" role="status"></p>

        <section class="bloc">
            <h2>Postuler</h2>
            <form id="postuler">
                <label>Catégorie <select name="categorie" id="categorie" required></select></label>
                <p id="conditions"></p>
                <label>Nom <input name="nom" required></label>
                <label>Photo <input type="file" name="photo" accept="image/*" required></label>
                <label>Numéro de téléphone <input type="tel" name="tel" required></label>
                <label>Niveau <select name="niveau"><option>Niveau 3</option><option>Niveau 4</option></select></label>
                <div id="questions"></div>
                <button class="actif">Postuler</button>
            </form>
        </section>

        <section class="bloc">
            <h2>Voter</h2>
            <label>Ton matricule <input id="matricule"></label>
            <label>Ton niveau <select id="mon-niveau"><option>Niveau 3</option><option>Niveau 4</option><option>Autre</option></select></label>
            <div id="concours"></div>
        </section>

        <section class="bloc">
            <h2>Participer à une activité</h2>
            <form id="inscrire">
                <label>Activité <select name="activite" id="activite" required></select></label>
                <label>Nom <input name="nom" required></label>
                <label>Numéro de téléphone <input type="tel" name="tel" required></label>
                <button class="actif">M’inscrire</button>
            </form>
        </section>

        <template id="modele-question"><label><span></span></label></template>
        <template id="modele-concours">
            <article>
                <h3></h3>
                <p class="periode"></p>
                <div class="nomines"></div>
                <div class="gagnant" hidden><img alt="Photo du gagnant"><p></p></div>
            </article>
        </template>
        <template id="modele-nomine">
            <div class="ligne"><img alt=""><span></span><button type="button">Voter</button></div>
        </template>
    </main>

    <script src="{{ asset('js/donnees.js') }}" defer></script>
    <script src="{{ asset('js/git-award.js') }}" defer></script>
</body>
</html>