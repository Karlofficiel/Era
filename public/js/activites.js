// Aperçu sans back-end : la liste disparaît au rechargement
const formulaire = document.getElementById('form-activites');

formulaire.addEventListener('submit', (event) => {
    event.preventDefault();
    const donnees = new FormData(formulaire);
    const element = document.createElement('li');
    const date = donnees.get('date').split('-').reverse().join('/');
    element.textContent = `${donnees.get('nom')}\n${date} à ${donnees.get('heure')}, ${donnees.get('lieu')}\n${donnees.get('description')}`;

    const affiche = donnees.get('affiche');
    if (affiche.size > 0) {
        const image = document.createElement('img');
        image.src = URL.createObjectURL(affiche);
        image.alt = `Affiche : ${donnees.get('nom')}`;
        element.appendChild(image);
    }
    document.getElementById('liste-activites').prepend(element);
    document.getElementById('vide-activites').hidden = true;
    formulaire.reset();
});