const fenetre = document.getElementById('confirmation');

document.getElementById('ouvrir-deconnexion').addEventListener('click', () => {
    fenetre.showModal();
});

document.getElementById('confirmer-deconnexion').addEventListener('click', () => {
    fenetre.close();
    // Ajoutez ici votre déconnexion
});