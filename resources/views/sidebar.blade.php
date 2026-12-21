<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

<svg style="display:none">
    <symbol id="user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="parrain" viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M19 8v6M16 11h6"/></symbol>
    <symbol id="logout" viewBox="0 0 24 24"><path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/></symbol>
</svg>

<input type="checkbox" id="menu" hidden>
<label for="menu" class="burger">☰</label>
<label for="menu" class="overlay"></label>

<aside class="sidebar">
    <div class="logo"><i></i><b> Mon</b>&nbsp Espace</div>

    <a href="/profil" class="active"><svg><use href="#user"/></svg>Mon profil</a>
    <a href="#"><svg><use href="#parrain"/></svg>Voir mon Parrain</a>

    <button type="button" id="ouvrir-deconnexion"><svg><use href="#logout"/></svg>Déconnexion</button>
</aside>

<dialog id="confirmation">
    <p>Voulez-vous vraiment vous déconnecter ?</p>
    <form method="dialog">
        <button autofocus>Annuler</button>
        <button type="button" class="oui" id="confirmer-deconnexion">Oui, me déconnecter</button>
    </form>
</dialog>

<script src="{{ asset('js/sidebar.js') }}" defer></script>