<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil</title>
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
</head>
<body>
    @include('sidebar')
    @include('partials.alerte-mot-de-passe')

    <main class="profil">
        <h1>Mon profil</h1>
        <p class="gris">Gérez vos informations personnelles.</p>

        @if (session('message'))
            <p style="color:#15803d">{{ session('message') }}</p>
        @endif

        @foreach ($errors->all() as $erreur)
            <p style="color:#b91c1c">{{ $erreur }}</p>
        @endforeach

        <div class="grille">
            <section class="carte identite">
                <div class="avatar" id="avatar" style="overflow:hidden">
                    @if ($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}" alt="Ma photo" style="width:100%;height:100%;object-fit:cover">
                    @else
                        {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                    @endif
                </div>
                <h2>{{ $user->name }}</h2>
                <p class="gris">{{ $user->email ?? 'Email non renseigné' }}</p>
                <p class="gris">{{ $user->matricule }} {{ $user->filiere }} {{ $user->niveau }}</p>
                <input type="file" id="photo" name="photo" form="formulaire" accept="image/*" hidden>
                <button type="button" id="changer-photo" class="secondaire">Changer la photo</button>
            </section>

            <section class="carte">
                <h3>Bio et informations</h3>
                <form id="formulaire" method="post" action="/profil" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <label class="large" id="mot-de-passe">Mot de passe actuel <input type="password" name="mot_de_passe_actuel" autocomplete="current-password"></label>
                    <label>Nouveau mot de passe <input type="password" name="password" autocomplete="new-password" placeholder="8 caractères minimum"></label>
                    <label>Confirmation <input type="password" name="password_confirmation" autocomplete="new-password"></label>
                    <label>Numéro de téléphone <input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}"></label>
                    <label class="large">Email <input type="email" name="email" value="{{ old('email', $user->email) }}"></label>
                    <label class="large">Bio <input type="text" name="bio" value="{{ old('bio', $user->bio) }}"></label>
                    <label class="large">Localisation <input type="text" name="localisation" value="{{ old('localisation', $user->localisation) }}"></label>
                    <button type="submit" class="principal">Enregistrer</button>
                </form>
            </section>
        </div>
    </main>

    <script src="{{ asset('js/profil.js') }}" defer></script>
</body>
</html>