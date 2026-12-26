const champ = document.getElementById('password');
const oeil = document.getElementById('voir');

oeil.addEventListener('click', () => {
    const cache = champ.type === 'password';
    champ.type = cache ? 'text' : 'password';
    oeil.setAttribute('aria-pressed', cache);
    oeil.setAttribute('aria-label', cache ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
});

document.querySelectorAll('[data-aide]').forEach((bouton) => {
    bouton.addEventListener('click', () => {
        document.getElementById('aide').textContent = bouton.dataset.aide;
    });
});