<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil</title>
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
</head>
<body>
    @include('sidebar');

    <main class="profil">
        <h1>Mon profil</h1>
        <p class="gris">Gérez vos informations personnelles.</p>

        <div class="grille">
            <section class="carte identite">
                <div class="avatar" id="avatar">JD</div>
                <h2>John Doe</h2>
                <p class="gris">john@example.com</p>
                <p class="gris">Développeur Full-Stack</p>
                <input type="file" id="photo" accept="image/*" hidden>
                <button type="button" id="changer-photo" class="secondaire">Changer la photo</button>
            </section>

            <section class="carte">
                <h3>Bio et informations</h3>
                <form id="formulaire">
                    <label>Nom Complet <input type="text" placeholder="John Doe"></label>
                    <label>Numéro de téléphone <input type="text" placeholder="+237 682 24 58 90"></label>
                    <label class="large">Email <input type="email" placeholder="john@example.com"></label>
                    <label class="large">Bio <input type="text" placeholder="Passionné par la création de bons produits , ùDéveloppeur Full-Stack"></label>
                    <label class="large">Localisation <input type="text" placeholder="Douala, Cameroun"></label>
                    <button type="submit" class="principal">Enregistrer</button>
                </form>
            </section>
        </div>
    </main>

    <script src="{{ asset('js/profil.js') }}" defer></script>
</body>
</html>