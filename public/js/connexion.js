const champ = document.getElementById('password');
const bouton = document.getElementById('voir');

bouton.addEventListener('click', () => {
    const cache = champ.type === 'password';
    champ.type = cache ? 'text' : 'password';
    bouton.setAttribute('aria-pressed', cache);
    bouton.setAttribute('aria-label', cache ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
});

const formulaire = document.getElementById('connexion');

// Sans back-end : aucune vérification des identifiants
formulaire.addEventListener('submit', (event) => {
    event.preventDefault();
    window.location.href = formulaire.dataset.suite;
});

document.getElementById('oublie').addEventListener('click', () => {
    document.getElementById('aide').textContent = 'Contactez l’administrateur pour réinitialiser votre mot de passe.';
});