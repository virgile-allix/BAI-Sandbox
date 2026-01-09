document.addEventListener('DOMContentLoaded', async function() {
    const banner = document.getElementById('cookie-banner');
    const overlay = document.getElementById('cookie-overlay');
    const checkbox = document.getElementById('cookie-consent-checkbox');
    const validateBtn = document.getElementById('cookie-validate');
    const refuseBtn = document.getElementById('cookie-refuse');

    if (!banner || !overlay || !checkbox || !validateBtn || !refuseBtn) {
        return;
    }

    // Vérifier si l'utilisateur a déjà donné son consentement
    const hasConsent = await checkConsent();

    if (!hasConsent) {
        showBanner();
    }

    // Activer/désactiver le bouton Valider selon la checkbox
    checkbox.addEventListener('change', function() {
        validateBtn.disabled = !checkbox.checked;
    });

    // Bouton Valider
    validateBtn.addEventListener('click', async function() {
        if (checkbox.checked) {
            await saveConsent('accepte');
            hideBanner();
        }
    });

    // Bouton Refuser
    refuseBtn.addEventListener('click', async function() {
        await saveConsent('refuse');
        hideBanner();
    });

    // Fonctions d'affichage/masquage
    function showBanner() {
        banner.style.display = 'block';
        overlay.style.display = 'block';
    }

    function hideBanner() {
        banner.style.display = 'none';
        overlay.style.display = 'none';
    }
});

/**
 * Vérifier si l'utilisateur a déjà un consentement
 */
async function checkConsent() {
    // Vérifier uniquement en base de données
    const response = await window.axios.get('/api/consent/status');

    // Si has_consent est true ET qu'il y a un choix, c'est bon
    if (response.data.has_consent && response.data.choix) {
        return true;
    }

    // Sinon, pas de consentement (NULL ou vide)
    return false;
}

/**
 * Enregistrer le consentement
 */
async function saveConsent(choix) {
    // Sauvegarder uniquement en base de données
    await window.axios.post('/api/consent', {
        choix: choix
    });
}

/**
 * Fonction globale pour rouvrir le bandeau
 */
window.reopenCookieBanner = async function() {
    // Réinitialiser en base de données
    await window.axios.post('/api/consent/reset');

    // Réafficher le bandeau
    const banner = document.getElementById('cookie-banner');
    const overlay = document.getElementById('cookie-overlay');

    if (banner && overlay) {
        const checkbox = document.getElementById('cookie-consent-checkbox');
        if (checkbox) {
            checkbox.checked = false;
        }
        document.getElementById('cookie-validate').disabled = true;
        banner.style.display = 'block';
        overlay.style.display = 'block';
    }
};
