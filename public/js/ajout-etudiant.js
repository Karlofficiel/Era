// Lit le fichier dans le navigateur : rien n’est enregistré (sans back-end)
const $ = (id) => document.getElementById(id);

function cellule(balise, texte) {
    const element = document.createElement(balise);
    element.textContent = texte;
    return element;
}

async function lireFichier(fichier) {
    const csv = fichier.name.toLowerCase().endsWith('.csv');
    const classeur = csv
        ? XLSX.read(await fichier.text(), { type: 'string', raw: true })
        : XLSX.read(await fichier.arrayBuffer());
    const feuille = classeur.Sheets[classeur.SheetNames[0]];
    return XLSX.utils.sheet_to_json(feuille, { header: 1, raw: false, defval: '', blankrows: false });
}

let colonnes = [];
let etudiants = [];
let page = 1;

function afficherPage() {
    // La recherche ignore les majuscules et les accents
    const simple = (texte) => String(texte).normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();
    const mot = simple($('recherche').value.trim());
    const trouves = etudiants.filter((ligne) => simple(ligne.join(' ')).includes(mot));

    const parPage = Number($('par-page').value);
    const pages = Math.max(1, Math.ceil(trouves.length / parPage));
    const debut = (page - 1) * parPage;
    $('total').textContent = `${trouves.length} étudiant(s)`;

    $('lignes').replaceChildren(...trouves.slice(debut, debut + parPage).map((ligne) => {
        const rangee = document.createElement('tr');
        rangee.append(...colonnes.map((_, i) => cellule('td', ligne[i] ?? '')));
        return rangee;
    }));

    $('page').textContent = `Page ${page} sur ${pages}`;
    $('precedent').disabled = page === 1;
    $('suivant').disabled = page === pages;
}

$('precedent').addEventListener('click', () => { page -= 1; afficherPage(); });
$('suivant').addEventListener('click', () => { page += 1; afficherPage(); });

// Revenir à la première page après une recherche ou un changement de taille
['recherche', 'par-page'].forEach((id) => {
    $(id).addEventListener('input', () => { page = 1; afficherPage(); });
});
$('fichier').addEventListener('change', () => {
    $('carte-liste').hidden = true;
    $('message').textContent = '';
});

$('form-ajout').addEventListener('submit', async (event) => {
    event.preventDefault();
    $('carte-liste').hidden = true;
    try {
        const [entetes, ...lignes] = await lireFichier($('fichier').files[0]);
        if (!entetes || !lignes.length) throw new Error('vide');

        $('entetes').replaceChildren(...entetes.map((titre) => cellule('th', titre)));
        colonnes = entetes;
        etudiants = lignes;
        page = 1;
        $('recherche').value = '';
        afficherPage();

        $('carte-liste').hidden = false;
        $('message').textContent = '';
    } catch {
        $('message').textContent = 'Impossible de lire ce fichier. Vérifiez qu’il contient une ligne de titres et des étudiants.';
    }
});