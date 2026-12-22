<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vue d’ensemble</title>
    <link rel="stylesheet" href="{{ asset('css/vue.css') }}">
</head>
<body>
    @include('sidebar')

    <main class="profil dashboard">
    <h1>Vue d’ensemble</h1>
    <p class="subtitle">Bienvenue, Administrateur</p>

    <section class="stats" aria-label="Statistiques">
        <article class="card">
            <svg class="icon" viewBox="0 0 24 24"><path d="M12 4a4 4 0 1 0 0 8 4 4 0 1 0 0-8zM5 20c0-4 3-6 7-6s7 2 7 6"/></svg>
            <h2>Étudiants</h2>
            <p class="value" data-count="240">240</p>
        </article>

        <article class="card">
            <svg class="icon" viewBox="0 0 24 24"><path d="M9 4a4 4 0 1 0 0 8 4 4 0 1 0 0-8zM2 20c0-4 3-6 7-6s7 2 7 6M19 8v6M16 11h6"/></svg>
            <h2>Parrains</h2>
            <p class="value" data-count="120">120</p>
        </article>

        <article class="card">
            <svg class="icon" viewBox="0 0 24 24"><path d="M9 4a4 4 0 1 0 0 8 4 4 0 1 0 0-8zM2 20c0-4 3-6 7-6s7 2 7 6M19 8v6M16 11h6"/></svg>
            <h2>Filleuls</h2>
            <p class="value" data-count="120">120</p>
        </article>

        <article class="card">
            <svg class="icon" viewBox="0 0 24 24"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg>
            <h2>Activités</h2>
            <p class="value" data-count="8">8</p>
        </article>
    </section>

    <!-- <section class="card attribution">
        <h2>Attribution des parrains</h2>
        <div class="row"><span>Étudiants associés</span><strong>75 %</strong></div>
        <progress max="100" value="75">75 %</progress>
    </section> -->

    <section class="card prochaines">
        <h2>Prochaines activités</h2>
        <ul>
            <li>Match de football <time>08 janvier à 14h00</time></li>
            <li>Cérémonie de parrainage <time>15 janvier à 10h00</time></li>
        </ul>
    </section>
    </main>

    <script src="{{ asset('js/vue.js') }}" defer></script>
</body>
</html>