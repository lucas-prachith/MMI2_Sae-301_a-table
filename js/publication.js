const formulaire = document.querySelector('#formulaire');
const etapes = document.querySelectorAll('.etape');   // les 4 blocs
let actuelle = 0;                                     // on commence à la photo

// Affiche le bloc n et cache les autres
function afficher(n) {
    etapes.forEach((etape, i) => etape.hidden = i !== n);
    actuelle = n;
    etapes[n].querySelector('h2').focus();            // le lecteur d'écran annonce l'étape

    if (n === 3) {                                    // dernière étape : le résumé
        // textContent affiche du texte, jamais du code HTML
        document.querySelector('#resume').textContent =
            'Plat : ' + formulaire.elements.nom_plat.value +
            ' (' + formulaire.elements.type.value + ')';
    }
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