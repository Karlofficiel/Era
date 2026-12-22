// Aperçu sans back-end : la liste disparaît au rechargement
const formulaire = document.getElementById('form-annonces');

formulaire.addEventListener('submit', (event) => {
    event.preventDefault();
    const donnees = new FormData(formulaire);
    const element = document.createElement('li');
    const notification = donnees.has('notifier') ? 'Notification demandée' : 'Sans notification';
    element.textContent = `${donnees.get('titre')}\n${donnees.get('message')}\n${notification}`;
    document.getElementById('liste-annonces').prepend(element);
    document.getElementById('vide-annonces').hidden = true;
    formulaire.reset();
});