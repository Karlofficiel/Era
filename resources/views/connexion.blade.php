<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/connexion.css') }}?v=5">
</head>
<body>
    <a class="retour" href="{{ url('/') }}" aria-label="Retour">←</a>

    <main class="carte">
        <section class="accueil">
            <div class="tech" aria-hidden="true">
                <svg viewBox="0 0 200 140"><path d="M10 110L55 70l50 20 35-55 50 25M55 70L45 20l95 15M105 90l40 40"/><circle cx="10" cy="110" r="4"/><circle cx="55" cy="70" r="6"/><circle cx="105" cy="90" r="4"/><circle cx="140" cy="35" r="6"/><circle cx="190" cy="60" r="4"/><circle cx="45" cy="20" r="4"/><circle cx="145" cy="130" r="4"/></svg>
                <span>&lt;/&gt;</span>
                <span>{ }</span>
                <span>01</span>
                <span>git</span>
            </div>
            <p class="badge">Content de vous revoir</p>
            <h2>Retrouvez <span>votre espace étudiant.</span></h2>
            <p>Suivez la vie de votre filière au même endroit.</p>
            <ul>
                <li>Activités et annonces</li>
                <li>Parrains et filleuls</li>
                <li>Candidatures et votes du Git Award</li>
            </ul>
        </section>

        <section class="formulaire">
            <div class="marque"><span class="logo"></span><p><strong>Mon</strong> Espace</p></div>
            <h1>Connexion</h1>
            <p class="gris">Entrez vos identifiants pour accéder à votre espace.</p>

            <form id="connexion" data-suite="{{ url('/') }}">
                <label for="email">Matricule</label>
                <div class="champ">
                    <svg class="icone" viewBox="0 0 24 24"><path d="M3 6h18v12H3zM3 7l9 7 9-7"/></svg>
                    <input type="text" id="mat" name="mat" autocomplete="mat" required autofocus>
                    
                </div>

                <label for="password">Mot de passe</label>
                <div class="champ">
                    <svg class="icone" viewBox="0 0 24 24"><path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" id="voir" aria-label="Afficher le mot de passe" aria-pressed="false">
                        <svg class="icone" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 1 0 0 6 3 3 0 1 0 0-6z"/></svg>
                    </button>
                </div>

                <label for="niveau">Niveau</label>
                <div class="champ">
                    <svg class="icone" viewBox="0 0 24 24"><path d="M2 9l10-5 10 5-10 5zM6 11v5c3 3 9 3 12 0v-5"/></svg>
                    <select id="niveau" name="niveau" required>
                        <option value="">Votre niveau</option>
                        <option value="3">Niveau 3</option>
                        <option value="4">Niveau 4</option>
                    </select>
                </div>

                <div class="options">
                    <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
                    <button type="button" id="oublie" class="lien">Mot de passe oublié ?</button>
                </div>
                <p id="aide" role="status"></p>
                <button type="submit" class="principal">Se connecter</button>
            </form>
        </section>
    </main>

    <footer class="pied">
        <p>© {{ date('Y') }} Mon Espace. Tous droits réservés.</p>
        <p>Créé par <strong>Karl Officiel</strong></p>
    </footer>

    <script src="{{ asset('js/connexion.js') }}" defer></script>
</body>
</html>