// chaque bouton ouvre le panneau dont l'id est écrit dans data-panneau
document.querySelectorAll('.ouvrir-com').forEach(bouton => {
    bouton.addEventListener('click', () => {
        document.getElementById(bouton.dataset.panneau).showModal();
    });
});

// après l'envoi d'un commentaire, on rouvre le bon panneau
const aRouvrir = document.querySelector('[data-rouvrir]');
if (aRouvrir) aRouvrir.showModal();