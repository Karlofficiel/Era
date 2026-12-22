const $ = (id) => document.getElementById(id);
const cloner = (id) => $(id).content.firstElementChild.cloneNode(true);
const categories = () => lire(CLE, { categories: [], fonctions: {} }).categories;
const actif = () => lire(CLE, { fonctions: {} }).fonctions.Concours !== false;
const dire = (texte) => { $('message').textContent = texte; alert(texte); };

function remplir(select, choix) {
    const avant = select.value;
    select.replaceChildren(...choix.map(([valeur, texte]) => new Option(texte, valeur)));
    if (choix.some(([valeur]) => valeur === avant)) select.value = avant;
}

function questions() {
    const c = categories().find((x) => x.id === $('categorie').value);
    $('conditions').textContent = c ? c.conditions : '';
    $('questions').replaceChildren(...(c ? c.champs : []).map((champ, i) => {
        const bloc = cloner('modele-question');
        const saisie = document.createElement(champ.type === 'textarea' ? 'textarea' : 'input');
        if (champ.type === 'file') saisie.type = 'file';
        saisie.name = `question-${i}`;
        bloc.querySelector('span').textContent = champ.libelle;
        bloc.appendChild(saisie);
        return bloc;
    }));
}

function concours() {
    $('concours').replaceChildren(...(actif() ? categories() : []).map((c) => {
        const bloc = cloner('modele-concours');
        const enCours = ouvert(c.votes, c.voteDebut, c.voteFin);
        const date = (d) => d ? new Date(d).toLocaleString('fr-FR') : 'non fixée';
        bloc.querySelector('h3').textContent = c.nom;
        bloc.querySelector('.periode').textContent = `Votes : ${c.votes}. Ouverture ${date(c.voteDebut)}, clôture ${date(c.voteFin)}. Votants : ${c.votants || 'Tout le monde'}.`;
        bloc.querySelector('.nomines').replaceChildren(...c.candidats.map((n, i) => {
            const ligne = cloner('modele-nomine');
            const image = ligne.querySelector('img');
            if (n.photo) image.src = n.photo; else image.hidden = true;
            ligne.querySelector('span').textContent = c.direct ? `${n.nom} : ${n.voix} vote(s)` : n.nom;
            const bouton = ligne.querySelector('button');
            bouton.disabled = !enCours;
            bouton.addEventListener('click', () => voter(c.id, i));
            return ligne;
        }));
        if (c.resultat) {
            const zone = bloc.querySelector('.gagnant');
            zone.hidden = false;
            zone.querySelector('img').src = c.resultat.photo;
            zone.querySelector('p').textContent = `Gagnant : ${c.resultat.nom}. Prix : ${c.recompense}. ${c.resultat.description || ''}`;
        }
        return bloc;
    }));
}

function voter(id, index) {
    const config = lire(CLE, null);
    const c = config.categories.find((x) => x.id === id);
    const matricule = $('matricule').value.trim().toUpperCase();
    if (!matricule) return dire('Écris d’abord ton matricule.');
    if (!ouvert(c.votes, c.voteDebut, c.voteFin)) return dire('Les votes sont fermés.');
    if (c.votants && c.votants !== 'Tout le monde' && c.votants !== $('mon-niveau').value) return dire(`Vote réservé au ${c.votants}.`);
    c.ontVote = c.ontVote || [];
    if (c.ontVote.includes(matricule)) return dire('Tu as déjà voté dans cette catégorie.');
    c.ontVote.push(matricule);
    c.candidats[index].voix += 1;
    ecrire(CLE, config);
    concours();
    dire('Vote enregistré.');
}

function afficher() {
    const ouvertes = actif() ? categories().filter((c) => c.mode === 'formulaire' && ouvert(c.candidatures, c.candDebut, c.candFin)) : [];
    remplir($('categorie'), ouvertes.map((c) => [c.id, c.nom]));
    remplir($('activite'), lire('activites', []).map((nom) => [nom, nom]));
    concours();
}

$('postuler').addEventListener('submit', async (event) => {
    event.preventDefault();
    const formulaire = event.target;
    const donnees = new FormData(formulaire);
    const photo = await reduire(donnees.get('photo'));
    const config = lire(CLE, null);
    const c = config && config.categories.find((x) => x.id === donnees.get('categorie'));
    if (!c || !ouvert(c.candidatures, c.candDebut, c.candFin)) return dire('Les candidatures sont fermées.');
    if (c.niveaux.length && !c.niveaux.includes(donnees.get('niveau'))) return dire('Ton niveau n’est pas concerné.');
    c.demandes = c.demandes || [];
    c.demandes.push({
        nom: donnees.get('nom'), tel: donnees.get('tel'), niveau: donnees.get('niveau'), photo,
        reponses: c.champs.map((champ, i) => `${champ.libelle} : ${donnees.get(`question-${i}`)?.name ?? donnees.get(`question-${i}`)}`)
    });
    if (!ecrire(CLE, config)) return dire('Enregistrement impossible : espace plein.');
    formulaire.reset();
    questions();
    dire('Candidature envoyée.');
});

$('inscrire').addEventListener('submit', (event) => {
    event.preventDefault();
    ecrire('inscriptions', [...lire('inscriptions', []), Object.fromEntries(new FormData(event.target))]);
    event.target.reset();
    dire('Inscription envoyée.');
});

$('categorie').addEventListener('change', questions);
window.addEventListener('storage', () => { afficher(); });
afficher();
questions();