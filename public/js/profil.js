const photo = document.getElementById('photo');

document.getElementById('changer-photo').addEventListener('click', () => photo.click());

// Aperçu de la photo choisie (rien n'est envoyé)
photo.addEventListener('change', () => {
    const fichier = photo.files[0];
    if (!fichier) return;

    const avatar = document.getElementById('avatar');
    avatar.style.backgroundImage = `url(${URL.createObjectURL(fichier)})`;
    avatar.textContent = '';
});

document.getElementById('formulaire').addEventListener('submit', (e) => {
    e.preventDefault();
    // Ajoutez ici votre enregistrement
});