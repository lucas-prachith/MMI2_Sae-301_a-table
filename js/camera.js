// Aide IA Claude : https://claude.ai/share/7f75bf2e-9c27-47ca-9838-7ad360d4d992

const video = document.querySelector('#video');
const canvas = document.querySelector('#canvas');
const apercu = document.querySelector('#apercu');
const champ = document.querySelector('#photo');
const message = document.querySelector('#message');
const btnOuvrir = document.querySelector('#ouvrir');
const btnPrendre = document.querySelector('#prendre');
const btnReprendre = document.querySelector('#reprendre');
let flux = null;                              // le direct de la caméra

function eteindreCamera() {
    if (flux) flux.getTracks().forEach(piste => piste.stop());
    video.hidden = true;
    btnPrendre.hidden = true;
}

async function ouvrirCamera() {               // async : on attend la réponse de la personne
    try {
        // demande l'autorisation, caméra arrière sur téléphone
        flux = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        video.srcObject = flux;               // affiche le direct
        video.hidden = false;
        btnPrendre.hidden = false;
        btnOuvrir.hidden = true;
        btnReprendre.hidden = true;
        apercu.hidden = true;
        message.textContent = '';
    } catch (erreur) {                        // refus, pas de caméra ou pas de HTTPS
        message.textContent = 'Caméra indisponible (' + erreur.name + ') : choisis une photo ci-dessous.';
    }
}

function afficherApercu() {
    if (!champ.files[0]) return;              // aucun fichier : rien à montrer
    eteindreCamera();
    apercu.src = URL.createObjectURL(champ.files[0]);
    apercu.hidden = false;
    btnReprendre.hidden = false;
    btnOuvrir.hidden = true;
}

function prendrePhoto() {
    if (!video.videoWidth) return;            // caméra pas encore prête
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0); // fige l'image
    canvas.toBlob(blob => {                   // la transforme en fichier
        const boite = new DataTransfer();     // permet de remplir le champ fichier
        boite.items.add(new File([blob], 'plat.jpg', { type: 'image/jpeg' }));
        champ.files = boite.files;
        afficherApercu();
    }, 'image/jpeg', 0.9);
}

btnOuvrir.addEventListener('click', ouvrirCamera);
btnPrendre.addEventListener('click', prendrePhoto);
btnReprendre.addEventListener('click', () => { champ.value = ''; ouvrirCamera(); });
champ.addEventListener('change', afficherApercu);