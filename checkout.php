<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Valider la commande — FoodMarket';
$userInfo  = [];

if (isLoggedIn()) {
    $stmt = getDB()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([currentUser()['id']]);
    $userInfo = $stmt->fetch() ?: [];
}

include __DIR__ . '/includes/header.php';
?>

<div style="max-width:1100px;margin:2rem auto;padding:0 2rem;">
    <h1 style="font-size:1.6rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.5rem;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        Finaliser la commande
    </h1>
</div>

<div class="checkout-container">
    <div class="checkout-main">

        <?php if (!isLoggedIn()): ?>
        <div class="checkout-section">
            <h3>
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Identification
            </h3>
            <div class="auth-tabs" style="margin-bottom:1.5rem;">
                <button class="auth-tab active" data-target="co-login">Se connecter</button>
                <button class="auth-tab" data-target="co-register">Créer un compte</button>
            </div>
            <div class="auth-panel" id="co-login">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="login-email" class="form-input" placeholder="votre@email.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" id="login-password" class="form-input" placeholder="••••••••">
                    </div>
                </div>
                <div id="login-error" class="alert alert-error" style="display:none;"></div>
                <button class="btn-primary" onclick="doLogin()">Se connecter et continuer</button>
            </div>
            <div class="auth-panel" id="co-register" style="display:none;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" id="reg-nom" class="form-input" placeholder="Votre nom">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="reg-email" class="form-input" placeholder="votre@email.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <input type="tel" id="reg-phone" class="form-input" placeholder="+216 XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" id="reg-password" class="form-input" placeholder="Min. 6 caractères">
                    </div>
                </div>
                <div id="register-error" class="alert alert-error" style="display:none;"></div>
                <button class="btn-primary" onclick="doRegister()">Créer un compte et continuer</button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Delivery -->
        <div class="checkout-section">
            <h3>
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                Informations de livraison
            </h3>
            <div class="form-group">
                <label class="form-label">Adresse de livraison *</label>
                <input type="text" id="delivery-address" class="form-input" placeholder="Ex: 12 Rue de la Paix, Tunis" value="<?= htmlspecialchars($userInfo['adresse'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Numéro de téléphone *</label>
                <input type="tel" id="delivery-phone" class="form-input" placeholder="+216 XX XXX XXX" value="<?= htmlspecialchars($userInfo['telephone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Commentaire (optionnel)</label>
                <textarea id="delivery-note" class="form-textarea" placeholder="Instructions spéciales, allergies..."></textarea>
            </div>
        </div>

        <!-- Payment -->
        <div class="checkout-section">
            <h3>
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                Mode de paiement
            </h3>
            <div class="payment-methods">
                <label class="payment-option selected">
                    <input type="radio" name="payment" value="carte" checked> 💳 Carte bancaire
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="livraison"> 💵 À la livraison
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="mobile_money"> 📱 Mobile Money
                </label>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="checkout-sidebar">
        <div class="order-summary">
            <h3>📋 Récapitulatif</h3>
            <div id="summary-items"></div>
            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border);">
                <div class="summary-line"><span>Sous-total</span><span id="summary-subtotal">—</span></div>
                <div class="summary-line"><span>Frais de livraison</span><span>3.000 DT</span></div>
                <div class="summary-total"><span>Total</span><span id="summary-total">—</span></div>
            </div>
            <div id="checkout-alert" class="alert" style="display:none;margin-top:1rem;"></div>
            <button class="btn-primary" style="width:100%;padding:.9rem;font-size:1rem;margin-top:1rem;" onclick="placeOrder()">
                ✅ Confirmer la commande
            </button>
            <a href="index.php" style="display:block;text-align:center;margin-top:.75rem;font-size:.85rem;color:#78716C;">
                ← Continuer mes achats
            </a>
        </div>
    </div>
</div>

<script>
const DELIVERY_FEE = 3.000;
function fmt(p) { return parseFloat(p).toFixed(3) + ' DT'; }

function renderSummary() {
    const items = Cart.getItems();
    const container = document.getElementById('summary-items');
    if (!container) return;
    if (!items.length) {
        container.innerHTML = '<p style="text-align:center;color:#78716C;padding:1rem;">Panier vide</p>';
        document.getElementById('summary-subtotal').textContent = '0.000 DT';
        document.getElementById('summary-total').textContent = fmt(DELIVERY_FEE);
        return;
    }
    container.innerHTML = items.map(i => `
        <div class="summary-item">
            <div>
                <div class="summary-item-name">${i.nom}</div>
                <div class="summary-item-qty">x${i.quantite}</div>
            </div>
            <div class="summary-item-price">${fmt(i.prix * i.quantite)}</div>
        </div>`).join('');
    const sub = Cart.total();
    document.getElementById('summary-subtotal').textContent = fmt(sub);
    document.getElementById('summary-total').textContent    = fmt(sub + DELIVERY_FEE);
}

async function doLogin() {
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;
    const errEl = document.getElementById('login-error');
    errEl.style.display = 'none';
    if (!email || !password) { errEl.textContent = 'Veuillez remplir tous les champs.'; errEl.style.display='block'; return; }
    try {
        await apiFetch('/api/auth.php', { method:'POST', body:JSON.stringify({action:'login',email,password}) });
        location.reload();
    } catch(e) { errEl.textContent = e.message; errEl.style.display='block'; }
}

async function doRegister() {
    const nom=document.getElementById('reg-nom').value.trim(), email=document.getElementById('reg-email').value.trim(),
          phone=document.getElementById('reg-phone').value.trim(), password=document.getElementById('reg-password').value;
    const errEl=document.getElementById('register-error');
    errEl.style.display='none';
    if (!nom||!email||!phone||!password){errEl.textContent='Veuillez remplir tous les champs.';errEl.style.display='block';return;}
    try {
        await apiFetch('/api/auth.php',{method:'POST',body:JSON.stringify({action:'register',nom,email,telephone:phone,password})});
        location.reload();
    } catch(e){errEl.textContent=e.message;errEl.style.display='block';}
}

async function placeOrder() {
    const items = Cart.getItems();
    if (!items.length) { showToast('Votre panier est vide','error'); return; }
    const address = document.getElementById('delivery-address')?.value.trim();
    const phone   = document.getElementById('delivery-phone')?.value.trim();
    const note    = document.getElementById('delivery-note')?.value.trim();
    const payment = document.querySelector('input[name="payment"]:checked')?.value || 'livraison';
    if (!address||!phone) { showToast("Adresse et téléphone requis",'error'); return; }
    const alertEl = document.getElementById('checkout-alert');
    try {
        const data = await apiFetch('/api/commandes.php',{method:'POST',body:JSON.stringify({items,adresse_livraison:address,telephone:phone,note,mode_paiement:payment})});
        Cart.clear(); CartUI.updateBadge();
        alertEl.className='alert alert-success';
        alertEl.textContent=`✅ Commande #${data.commande_id} confirmée ! Livraison estimée: ${data.temps_livraison} min.`;
        alertEl.style.display='block';
        setTimeout(()=>{ window.location.href='commandes.php'; }, 2500);
    } catch(e) {
        alertEl.className='alert alert-error';
        alertEl.textContent=e.message;
        alertEl.style.display='block';
    }
}

document.addEventListener('DOMContentLoaded', renderSummary);
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
