<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion | Parrainage ENSPD</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/connexion.css') }}?v=8">
</head>
<body>
    <main class="carte">
        <section class="gauche">
            <header class="marque">
                <div id="ENSPD"><strong>ENSPD</strong>
                <small>École Nationale Supérieure Polytechnique</small></div>
            </header>
            <p class="plateforme">PLATEFORME DE PARRAINAGE</p>

            <div class="boite">
                <h1>Connexion</h1>
                <p class="intro">Connectez-vous pour accéder à votre Dashboard</p>

                <form id="connexion" method="POST" action="{{ url('/connexion') }}">
                    @csrf
                    @error('mat') <p role="alert" style="color:#b42318">{{ $message }}</p> @enderror

                    <label for="mat">Matricule</label>
                    <div class="champ">
                        <svg class="icone" viewBox="0 0 24 24"><path d="M3 5h18v14H3zM8 9a2 2 0 1 0 0 4 2 2 0 1 0 0-4zM5 16c1-3 5-3 6 0M14 10h4M14 14h4"/></svg>
                        <input type="text" id="mat" name="mat" value="{{ old('mat') }}" placeholder="Entrez votre matricule (ex: 21P2045)" autocomplete="username" required>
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
                        <button type="button" class="lien" data-aide="Contactez le comité pour réinitialiser votre mot de passe.">Mot de passe oublié ?</button>
                    </div>
                    <button type="submit" class="principal">Se connecter →</button>
                </form>
            </div>

            <p class="note">Événement du 03 au 06 Février | Thème : L’Élégance Africaine</p>
            <p class="note">Besoin d’aide ? <button type="button" class="lien" data-aide="Rapprochez-vous d’un membre du comité d’organisation.">Contacter le comité d’organisation</button></p>
            <p id="aide" class="note" role="status"></p>
        </section>

        <section class="visuel">
            {{-- PHOTO DE FOND : placez votre image dans public/images/parrainage.jpg --}}
            <img class="fond" src="{{ asset('images/parrainage.jpg') }}" alt="" onerror="this.hidden = true">

            <h2>PARRAINAGE ENSPD</h2>
            <p class="dates">03 - 06 FÉVRIER</p>
            <p class="theme">THÈME : L’ÉLÉGANCE AFRICAINE</p>
            <p>Célébrons la fraternité, le savoir et l’élégance africaine</p>
        </section>
    </main>

    <script src="{{ asset('js/connexion.js') }}" defer></script>
</body>
</html>