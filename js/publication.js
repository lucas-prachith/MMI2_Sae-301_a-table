// Aide IA Claude : https://claude.ai/share/7f75bf2e-9c27-47ca-9838-7ad360d4d992

const formulaire = document.querySelector('#formulaire');
const etapes = document.querySelectorAll('.etape');   // les 4 blocs
let actuelle = 0;                                     // on commence à la photo

// Affiche le bloc n et cache les autres
function afficher(n) {
    etapes.forEach((etape, i) => etape.hidden = i !== n);
    actuelle = n;
    etapes[n].querySelector('h2').focus();            // le lecteur d'écran annonce l'étape

    if (n === 3) remplirResume();   // seulement à la dernière étape
}

document.querySelectorAll('.suivant').forEach(bouton => {
    bouton.addEventListener('click', () => {
        const champs = etapes[actuelle].querySelectorAll('input, textarea');
        for (const champ of champs) {
            // champ vide alors qu'il est requis : message du navigateur, on reste ici
            if (!champ.reportValidity()) return;
        }
        afficher(actuelle + 1);
    });
});

// La flèche du haut : revient à l'étape d'avant, ou quitte si on est à la photo
document.querySelector('.retour').addEventListener('click', evenement => {
    if (actuelle > 0) {
        evenement.preventDefault();                   // empêche de suivre le lien
        afficher(actuelle - 1);
    }
});

// La touche Entrée dans un champ ne doit pas envoyer le formulaire trop tôt
formulaire.addEventListener('keydown', evenement => {
    if (evenement.key === 'Enter' && evenement.target.tagName === 'INPUT') {
        evenement.preventDefault();
    }
});





function remplirResume() {
    const champs = formulaire.elements;      // tous les champs, rangés par leur "name"

    // écrit un texte dans une case ; s'il est vide, on le signale
    const ecrire = (id, texte) => {
        document.querySelector(id).textContent = texte || 'Non renseigné';
    };

    ecrire('#r-nom', champs.nom_plat.value);
    ecrire('#r-type', champs.type.value);
    ecrire('#r-mot', champs.mot_cle.value);
    ecrire('#r-ingredients', champs.ingredients.value);
    ecrire('#r-description', champs.description.value);

    // reprend la photo déjà affichée à la première étape
    document.querySelector('#resume-photo').src = document.querySelector('#apercu').src;
}