// Prototype : la configuration est gardée dans ce navigateur (localStorage)
const FONCTIONS = ['Concours', 'Activités', 'Annonces', 'Parrainage', 'Galerie', 'Cotisations'];

const nouvelle = () => ({
    nom: 'Nouvelle catégorie', mode: 'formulaire', conditions: '', niveaux: [], recompense: '',
    champs: [{ libelle: 'Motivation', type: 'textarea' }], candidats: [],
    demandes: [], votants: 'Tout le monde', candDebut: '', candFin: '', voteDebut: '', voteFin: '',
    candidatures: 'Non ouvert', votes: 'Non ouvert', direct: false, resultat: null
});

let config = { fonctions: Object.fromEntries(FONCTIONS.map((f) => [f, true])), categories: [nouvelle()] };
try { config = JSON.parse(localStorage.getItem(CLE)) || config; } catch {}
const completer = () => { config.categories = config.categories.map((c) => ({ ...nouvelle(), id: Math.random().toString(36).slice(2), ...c })); };
completer();
ecrire(CLE, config);
let choix = 0;

const $ = (id) => document.getElementById(id);
const cloner = (id) => $(id).content.firstElementChild.cloneNode(true);

function sauver() {
    try {
        localStorage.setItem(CLE, JSON.stringify(config));
        $('info').textContent = 'Modifications gardées dans ce navigateur.';
    } catch {
        $('info').textContent = 'Enregistrement impossible : essayez une photo plus légère.';
    }
}

function afficher() {
    document.querySelectorAll('[data-fonction]').forEach((x) => { x.checked = config.fonctions[x.dataset.fonction]; });

    $('categories').replaceChildren(...config.categories.map((c, i) => {
        const bouton = cloner('modele-categorie');
        bouton.textContent = c.nom;
        bouton.dataset.i = i;
        bouton.classList.toggle('actif', i === choix);
        return bouton;
    }));

    $('inscriptions').replaceChildren(...lire('inscriptions', []).map((i) => {
        const ligne = document.createElement('li');
        ligne.textContent = `${i.activite} : ${i.nom}, ${i.tel}`;
        return ligne;
    }));

    const c = config.categories[choix];
    $('editeur').hidden = !c;
    $('aucune').hidden = Boolean(c);
    if (!c) return;

    document.querySelectorAll('[data-cle]').forEach((x) => { x.value = c[x.dataset.cle]; });
    document.querySelectorAll('[data-niveau]').forEach((x) => { x.checked = c.niveaux.includes(x.dataset.niveau); });
    document.querySelector('[data-direct]').checked = c.direct;
    document.querySelectorAll('[data-action="etat"]').forEach((x) => {
        x.classList.toggle('actif', c[x.parentElement.dataset.cible] === x.dataset.valeur);
    });

    $('bloc-formulaire').hidden = c.mode !== 'formulaire';
    $('champs').replaceChildren(...c.champs.map((champ, i) => {
        const ligne = cloner('modele-champ');
        ligne.querySelectorAll('[data-prop]').forEach((x) => {
            x.dataset.champ = i;
            x.value = champ[x.dataset.prop];
        });
        ligne.querySelector('button').dataset.i = i;
        return ligne;
    }));

    $('demandes').replaceChildren(...c.demandes.map((demande, i) => {
        const ligne = cloner('modele-demande');
        ligne.querySelector('img').src = demande.photo;
        ligne.querySelector('span').textContent = [demande.nom, demande.tel, demande.niveau, ...demande.reponses].join(', ');
        ligne.querySelector('button').dataset.i = i;
        return ligne;
    }));

    $('candidats').replaceChildren(...c.candidats.map((candidat) => {
        const ligne = cloner('modele-candidat');
        ligne.querySelector('span').textContent = candidat.nom;
        ligne.querySelector('strong').textContent = candidat.voix;
        return ligne;
    }));
    $('aucun-candidat').hidden = c.candidats.length > 0;
    $('nom-candidat').value = '';
    $('bouton-candidat').textContent = c.mode === 'nomination' ? 'Nommer' : 'Ajouter';

    $('publie').hidden = !c.resultat;
    $('a-publier').hidden = Boolean(c.resultat);
    $('choix-gagnant').replaceChildren(
        new Option('Choisir un candidat', ''),
        ...c.candidats.map((candidat) => new Option(candidat.nom))
    );
    $('message-publication').textContent = '';
    $('photo').value = '';
    if (c.resultat) {
        $('resultat-photo').src = c.resultat.photo;
        $('resultat-nom').textContent = c.resultat.nom;
        $('resultat-categorie').textContent = c.nom;
        $('resultat-recompense').textContent = c.recompense;
        $('resultat-description').textContent = c.resultat.description;
    }
}

const page = document.querySelector('.page-parametres');

page.addEventListener('change', ({ target }) => {
    const c = config.categories[choix];
    const d = target.dataset;
    if (d.fonction) config.fonctions[d.fonction] = target.checked;
    else if (d.cle) c[d.cle] = target.value;
    else if (d.niveau) c.niveaux = target.checked ? [...c.niveaux, d.niveau] : c.niveaux.filter((n) => n !== d.niveau);
    else if (d.champ) c.champs[d.champ][d.prop] = target.value;
    else if ('direct' in d) c.direct = target.checked;
    else return;
    sauver();
    // Redessiner après le clic en cours pour ne pas le perdre
    setTimeout(afficher, 150);
});

page.addEventListener('click', ({ target }) => {
    const d = target.dataset;
    if (!d.action) return;
    const c = config.categories[choix];

    if (d.action === 'publier') {
        const nom = $('choix-gagnant').value;
        const fichier = $('photo').files[0];
        let erreur = '';
        if (c.votes !== 'Clôturé') erreur = 'Clôturez d’abord les votes.';
        else if (!nom) erreur = 'Ajoutez puis choisissez un candidat.';
        else if (!fichier) erreur = 'Ajoutez la photo du gagnant.';
        $('message-publication').textContent = erreur;
        if (erreur) return;

        const lecteur = new FileReader();
        lecteur.onload = () => {
            c.resultat = { nom, photo: lecteur.result, description: $('description').value };
            sauver();
            afficher();
        };
        lecteur.readAsDataURL(fichier);
        return;
    }

    if (d.action === 'choisir') choix = Number(d.i);
    if (d.action === 'ajouter-categorie') choix = config.categories.push(nouvelle()) - 1;
    if (d.action === 'supprimer-categorie') {
        if (!confirm('Supprimer cette catégorie ?')) return;
        config.categories.splice(choix, 1);
        choix = 0;
    }
    if (d.action === 'depublier') c.resultat = null;
    if (d.action === 'accepter') {
        const [demande] = c.demandes.splice(d.i, 1);
        c.candidats.push({ nom: demande.nom, photo: demande.photo, voix: 0 });
    }
    if (d.action === 'ajouter-champ') c.champs.push({ libelle: 'Nouveau champ', type: 'text' });
    if (d.action === 'retirer-champ') c.champs.splice(d.i, 1);
    if (d.action === 'etat') {
        const cible = target.parentElement.dataset.cible;
        c[cible] = d.valeur;
        if (cible === 'votes' && d.valeur !== 'Clôturé') c.resultat = null;
    }
    if (d.action === 'ajouter-candidat') {
        const nom = $('nom-candidat').value.trim();
        if (!nom) return;
        c.candidats.push({ nom, voix: 0 });
    }
    sauver();
    afficher();
});

afficher();

// Actualisation en direct quand un autre onglet ajoute un vote ou une candidature
window.addEventListener('storage', () => {
    config = lire(CLE, config);
    completer();
    afficher();
});