// Fonctions partagées (données gardées dans ce navigateur, sans back-end)
const CLE = 'parametres-concours';
const lire = (cle, defaut) => { try { return JSON.parse(localStorage.getItem(cle)) || defaut; } catch { return defaut; } };
const ecrire = (cle, valeur) => { try { localStorage.setItem(cle, JSON.stringify(valeur)); return true; } catch { return false; } };

// Ouvert seulement si l'état est « Ouvert » et que la date est dans la période
const ouvert = (etat, debut, fin) => etat === 'Ouvert'
    && (!debut || Date.now() >= new Date(debut)) && (!fin || Date.now() <= new Date(fin));

// Réduit une photo pour qu'elle tienne dans le navigateur
async function reduire(fichier) {
    const image = await createImageBitmap(fichier);
    const taille = Math.min(1, 300 / Math.max(image.width, image.height));
    const toile = document.createElement('canvas');
    toile.width = image.width * taille;
    toile.height = image.height * taille;
    toile.getContext('2d').drawImage(image, 0, 0, toile.width, toile.height);
    return toile.toDataURL('image/jpeg', 0.8);
}
