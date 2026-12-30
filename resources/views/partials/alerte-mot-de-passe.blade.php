@if (auth()->check() && ! auth()->user()->password_changed_at)
    <style>
        .alerte-mdp { position: fixed; top: 16px; right: 16px; z-index: 1000; max-width: 280px;
            background: #b91c1c; color: #fff; padding: 12px 18px; border-radius: 12px;
            font: 700 14px 'DM Sans', sans-serif; text-decoration: none;
            box-shadow: 0 6px 20px rgba(0,0,0,.2); animation: vibrer 2.5s infinite; }
        @keyframes vibrer {
            0%, 24%, 100% { transform: translateX(0); }
            4%, 12%, 20%  { transform: translateX(-5px); }
            8%, 16%       { transform: translateX(5px); }
        }
        @media (prefers-reduced-motion: reduce) { .alerte-mdp { animation: none; } }
    </style>
    <a class="alerte-mdp" href="/profil#mot-de-passe" role="alert">⚠️ Changez votre mot de passe</a>
@endif