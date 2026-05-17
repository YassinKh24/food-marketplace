<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: /index.php'); exit; }

$db = getDB();
$stmt = $db->prepare("SELECT * FROM restaurants WHERE id = ? AND is_active = 1");
$stmt->execute([$id]);
$restaurant = $stmt->fetch();
if (!$restaurant) { header('Location: /index.php'); exit; }

$stmt = $db->prepare("SELECT * FROM plats WHERE restaurant_id = ? AND is_available = 1 ORDER BY categorie, nom");
$stmt->execute([$id]);
$plats = $stmt->fetchAll();

$categories = ['Entrées','Plats','Desserts','Boissons'];
$catIcons   = ['Entrées'=>'🥗','Plats'=>'🍽️','Desserts'=>'🍮','Boissons'=>'🥤'];
$platsByCategory = [];
foreach ($categories as $cat) {
    $platsByCategory[$cat] = array_values(array_filter($plats, fn($p) => $p['categorie'] === $cat));
}

$pageTitle = htmlspecialchars($restaurant['nom']) . ' — FoodMarket';
include __DIR__ . '/includes/header.php';
?>

<!-- Restaurant Banner -->
<div class="restaurant-header">
    <img src="<?= htmlspecialchars($restaurant['image'] ?? '') ?>"
         alt="<?= htmlspecialchars($restaurant['nom']) ?>"
         onerror="this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800'">
    <div class="restaurant-header-overlay">
        <div class="restaurant-header-info">
            <p style="color:rgba(255,255,255,.7);font-size:.9rem;margin-bottom:.3rem;"><?= htmlspecialchars($restaurant['type_cuisine']) ?></p>
            <h1><?= htmlspecialchars($restaurant['nom']) ?></h1>
            <div class="restaurant-header-meta">
                <span>📍 <?= htmlspecialchars($restaurant['adresse']) ?></span>
                <span>🕗 <?= htmlspecialchars($restaurant['horaires'] ?? 'Horaires non disponibles') ?></span>
                <span>⭐ <?= number_format($restaurant['note_moyenne'],1) ?>/5</span>
                <span>🚚 <?= $restaurant['temps_livraison_estime'] ?> min</span>
            </div>
        </div>
    </div>
</div>

<!-- Category Tabs -->
<div class="category-tabs">
    <button class="category-tab active" data-category="all">Tout voir</button>
    <?php foreach ($categories as $cat): ?>
        <?php if (!empty($platsByCategory[$cat])): ?>
        <button class="category-tab" data-category="<?= $cat ?>">
            <?= $catIcons[$cat] ?> <?= $cat ?>
            <small style="opacity:.6;margin-left:.25rem;">(<?= count($platsByCategory[$cat]) ?>)</small>
        </button>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php if ($restaurant['description']): ?>
<div style="padding:1rem 2rem;background:#FFF7ED;border-bottom:1px solid #FED7AA;">
    <p style="color:#92400E;font-size:.9rem;">ℹ️ <?= htmlspecialchars($restaurant['description']) ?></p>
</div>
<?php endif; ?>

<!-- Menu -->
<div class="menu-section">
    <?php foreach ($categories as $cat): ?>
    <?php if (!empty($platsByCategory[$cat])): ?>
    <div class="menu-section-block" data-category="<?= $cat ?>" style="margin-bottom:2.5rem;">
        <h2 class="menu-section-title">
            <?= $catIcons[$cat] ?> <?= $cat ?>
            <span style="font-family:'DM Sans',sans-serif;font-size:.82rem;font-weight:400;color:#78716C;">(<?= count($platsByCategory[$cat]) ?>)</span>
        </h2>
        <div class="plats-grid">
            <?php foreach ($platsByCategory[$cat] as $plat): ?>
            <div class="plat-card">
                <img class="plat-img"
                     src="<?= htmlspecialchars($plat['image'] ?? '') ?>"
                     alt="<?= htmlspecialchars($plat['nom']) ?>"
                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200'">
                <div class="plat-info">
                    <div class="plat-name"><?= htmlspecialchars($plat['nom']) ?></div>
                    <?php if ($plat['description']): ?>
                    <div class="plat-desc"><?= htmlspecialchars($plat['description']) ?></div>
                    <?php endif; ?>
                    <div class="plat-footer">
                        <span class="plat-price"><?= number_format($plat['prix'],3) ?> DT</span>
                        <button class="btn-add" onclick='addToCart(<?= json_encode([
                            "id"             => (int)$plat["id"],
                            "nom"            => $plat["nom"],
                            "prix"           => (float)$plat["prix"],
                            "image"          => $plat["image"] ?? "",
                            "restaurant_id"  => (int)$restaurant["id"],
                            "restaurant_nom" => $restaurant["nom"],
                        ]) ?>)'>
                            + Ajouter
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endforeach; ?>

    <?php if (empty($plats)): ?>
    <div class="no-results"><h3>Aucun plat disponible</h3></div>
    <?php endif; ?>
</div>

<script>
function addToCart(plat) {
    const current = Cart.getItems();
    if (current.length > 0 && current[0].restaurant_id !== plat.restaurant_id) {
        if (!confirm(`Votre panier contient des articles de "${current[0].restaurant_nom}". Vider le panier et commander ici ?`)) return;
        Cart.clear();
    }
    CartUI.addPlat(plat);
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
