<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paramètres</title>
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    <link rel="stylesheet" href="{{ asset('css/parametres.css') }}">
</head>
<body>
    @include('sidebar')

    <main class="page-parametres">
        <h1>Paramètres</h1>
        <p class="gris">Configurez les concours et les fonctionnalités de la plateforme.</p>
        <p id="info" role="status"></p>

        <section class="bloc">
            <h2>Fonctionnalités</h2>
            <!-- <div class="ligne">
                <label class="case"><input type="checkbox" data-fonction="Concours"> Concours</label>
                <label class="case"><input type="checkbox" data-fonction="Activités"> Activités</label>
                <label class="case"><input type="checkbox" data-fonction="Annonces"> Annonces</label>
                <label class="case"><input type="checkbox" data-fonction="Parrainage"> Parrainage</label>
                <label class="case"><input type="checkbox" data-fonction="Galerie"> Galerie</label>
                <label class="case"><input type="checkbox" data-fonction="Cotisations"> Cotisations</label>
            </div> -->
        </section>

        <section class="bloc">
            <h2>Catégories de concours</h2>
            <div class="ligne">
                <div id="categories" class="ligne"></div>
                <button type="button" data-action="ajouter-categorie">Ajouter une catégorie</button>
            </div>
        </section>

        <p id="aucune" hidden>Ajoutez une catégorie pour commencer.</p>

        <div id="editeur">
        <section class="bloc">
            <h2>Configuration</h2>
            <label>Nom <input data-cle="nom"></label>
            <label>Mode de candidature
                <select data-cle="mode">
                    <option value="formulaire">Inscription volontaire</option>
                    <option value="nomination">Nomination par un responsable</option>
                </select>
            </label>

            <label>Conditions de participation <input data-cle="conditions"></label>
            <label>Récompense <input data-cle="recompense"></label>
            <label>Qui peut voter <select data-cle="votants"><option>Tout le monde</option><option>Niveau 3</option><option>Niveau 4</option></select></label>
            <label>Ouverture des candidatures <input type="datetime-local" data-cle="candDebut"></label>
            <label>Clôture des candidatures <input type="datetime-local" data-cle="candFin"></label>
            <label>Ouverture des votes <input type="datetime-local" data-cle="voteDebut"></label>
            <label>Clôture des votes <input type="datetime-local" data-cle="voteFin"></label>
            <p>Niveaux concernés</p>

            <div class="ligne">
                <label class="case"><input type="checkbox" data-niveau="Niveau 3"> Niveau 3</label>
                <label class="case"><input type="checkbox" data-niveau="Niveau 4"> Niveau 4</label>  
            </div>
            <button type="button" data-action="supprimer-categorie">Supprimer la catégorie</button>
        </section>

        <section class="bloc" id="bloc-formulaire">
            <h2>Formulaire de candidature</h2>
            <div id="champs"></div>
            <button type="button" data-action="ajouter-champ">Ajouter un champ</button>
        </section>

        <section class="bloc">
            <h2>Candidatures et votes</h2>
            <p>Candidatures</p>
            <div class="ligne" data-cible="candidatures">
                <button type="button" data-action="etat" data-valeur="Non ouvert">Non ouvert</button>
                <button type="button" data-action="etat" data-valeur="Ouvert">Ouvert</button>
                <button type="button" data-action="etat" data-valeur="Suspendu">Suspendu</button>
                <button type="button" data-action="etat" data-valeur="Clôturé">Clôturé</button>
            </div>
            <p>Votes</p>
            <div class="ligne" data-cible="votes">
                <button type="button" data-action="etat" data-valeur="Non ouvert">Non ouvert</button>
                <button type="button" data-action="etat" data-valeur="Ouvert">Ouvert</button>
                <button type="button" data-action="etat" data-valeur="Suspendu">Suspendu</button>
                <button type="button" data-action="etat" data-valeur="Clôturé">Clôturé</button>
            </div>
            <label class="case"><input type="checkbox" data-direct> Montrer les résultats en direct aux étudiants</label>
        </section>

        <section class="bloc">
            <h2>Personnes qui ont postulé</h2>
            <div id="demandes"></div>
        </section>

        <section class="bloc">
            <h2>Nominés et votes en direct</h2>
            <div id="candidats"></div>
            <p id="aucun-candidat">Aucun candidat.</p>
            <div class="ligne">
                <input id="nom-candidat" placeholder="Nom du candidat" aria-label="Nom du candidat">
                <button type="button" data-action="ajouter-candidat" id="bouton-candidat">Ajouter</button>
            </div>
            <p class="gris">Les votes faits sur la page Git Award s’actualisent ici.</p>
        </section>

        <section class="bloc">
            <h2>Résultat définitif</h2>
            <div id="publie">
                <img id="resultat-photo" alt="Photo du gagnant">
                <p><strong id="resultat-nom"></strong></p>
                <p id="resultat-categorie"></p>
                <p id="resultat-recompense"></p>
                <p id="resultat-description"></p>
                <button type="button" data-action="depublier">Retirer la publication</button>
            </div>
            <div id="a-publier">
                <label>Gagnant <select id="choix-gagnant"></select></label>
                <label>Photo du gagnant <input type="file" id="photo" accept="image/*"></label>
                <label>Description <textarea id="description" rows="3"></textarea></label>
                <button type="button" class="actif" data-action="publier">Publier le résultat</button>
                <p id="message-publication" role="alert"></p>
            </div>
        </section>
        </div>

        <section class="bloc">
            <h2>Inscrits aux activités</h2>
            <ul id="inscriptions"></ul>
        </section>

        <template id="modele-demande">
            <div class="ligne"><img alt=""><span></span><button type="button" data-action="accepter">Ajouter aux nominés</button></div>
        </template>
        <template id="modele-categorie">
            <button type="button" data-action="choisir"></button>
        </template>
        <template id="modele-champ">
            <div class="ligne">
                <input data-prop="libelle" aria-label="Libellé">
                <select data-prop="type" aria-label="Type">
                    <option value="text">Texte court</option>
                    <option value="textarea">Texte long</option>
                    <option value="file">Fichier</option>
                </select>
                <button type="button" data-action="retirer-champ">Retirer</button>
            </div>
        </template>
        <template id="modele-candidat">
            <p><span></span> : <strong></strong> vote(s)</p>
        </template>
    </main>

    <script src="{{ asset('js/donnees.js') }}" defer></script>
    <script src="{{ asset('js/parametres.js') }}" defer></script>
</body>
</html>