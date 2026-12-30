<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

<svg style="display:none">

     <symbol id="vue-ensemble" viewBox="0 0 24 24"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></symbol>
     <symbol id="activites" viewBox="0 0 24 24"><path d="M3 12h4l3-8 4 16 3-8h4"/></symbol>
     <symbol id="annonces" viewBox="0 0 24 24"><path d="M3 10v4h4l10 5V5L7 10H3zM7 14l2 6h3l-2-4.5M20 9v6"/></symbol>
     <symbol id="award" viewBox="0 0 24 24"><path d="M12 3a6 6 0 1 0 0 12 6 6 0 1 0 0-12zM8.5 14L7 21l5-3 5 3-1.5-7"/></symbol>
     <symbol id="gift" viewBox="0 0 24 24"><path d="M5 11v10h14V11M3 7h18v4H3zM12 7v14M12 7C10 2 5 4 8 7M12 7c2-5 7-3 4 0"/></symbol>
     <symbol id="parametres" viewBox="0 0 24 24"><path d="M10 3h4l.5 2.6 1.5.9 2.5-.9 2 3.4-2 1.8v2.4l2 1.8-2 3.4-2.5-.9-1.5.9-.5 2.6h-4l-.5-2.6-1.5-.9-2.5.9-2-3.4 2-1.8v-2.4L3.5 9l2-3.4 2.5.9 1.5-.9zM12 9a3 3 0 1 0 0 6 3 3 0 1 0 0-6z"/></symbol>
     <symbol id="ajout-etudiant" viewBox="0 0 24 24"><path d="M9 4a4 4 0 1 0 0 8 4 4 0 1 0 0-8zM2 20c0-4 3-6 7-6s7 2 7 6M19 8v6M16 11h6"/></symbol>

    <symbol id="user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="parrain" viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M19 8v6M16 11h6"/></symbol>
    <symbol id="logout" viewBox="0 0 24 24"><path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/></symbol>
</svg>

<input type="checkbox" id="menu" hidden>
<label for="menu" class="burger">☰</label>
<label for="menu" class="overlay"></label>

<aside class="sidebar">
    <div class="logo"><i></i><b> Mon</b>&nbsp Espace</div>

    @if (auth()->user()?->role_id == 1)
        <a href="/vue" class="active"><svg class="icon"><use href="#vue-ensemble"/></svg> Vue d’ensemble</a>
        <a href="/activites"><svg class="icon"><use href="#activites"/></svg> Activités</a>
        <a href="/annonces"><svg class="icon"><use href="#annonces"/></svg> Annonces</a>
        <a href="/parametres"><svg class="icon"><use href="#parametres"/></svg> Paramètres</a>
        <a href="/ajout-etudiant"><svg class="icon"><use href="#ajout-etudiant"/></svg>  Ajouter des étudiants</a>
    @endif 

        <a href="/profil" class="#"><svg><use href="#user"/></svg>Mon profil</a>
        <a href="/git-award"><svg class="icon"><use href="#award"/></svg>Git Award</a>


    @if (auth()->user()?->role_id == 2)
        <a href="#"><svg><use href="#parrain"/></svg>Voir mon filleul</a>
    @elseif (auth()->user()?->role_id == 3)    
        <a href="#"><svg><use href="#parrain"/></svg>Voir mon Parrain</a>
    @endif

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