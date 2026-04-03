{{-- Overlay pour bloquer les interactions --}}
<div id="cookie-overlay" class="cookie-overlay"></div>

{{-- Bandeau cookies --}}
<div id="cookie-banner" class="cookie-banner" style="display: none;">
    <div class="cookie-banner-content">
        <h3>🍪 Gestion des cookies</h3>
        <p>
            Ce site utilise des cookies essentiels pour assurer son bon fonctionnement et la sécurité de vos données.
        </p>
        <p class="cookie-list">
            <strong>Cookies utilisés :</strong><br>
            • Cookie de préférences
        </p>
        <p class="cookie-info">
            <a href="{{ route('privacy.policy') }}">En savoir plus sur notre politique de confidentialité</a>
        </p>

        <div class="cookie-checkbox">
            <input type="checkbox" id="cookie-consent-checkbox" />
            <label for="cookie-consent-checkbox">J'accepte l'utilisation de cookies essentiels</label>
        </div>

        <div class="cookie-buttons">
            <button id="cookie-validate" class="btn-validate" disabled>Valider</button>
            <button id="cookie-refuse" class="btn-refuse">Refuser</button>
        </div>
    </div>
</div>

{{-- Bouton flottant pour gérer les préférences --}}
<button id="cookie-floating-btn" class="cookie-floating-btn" onclick="window.reopenCookieBanner()" title="Gérer mes préférences cookies">
    🍪
</button>
