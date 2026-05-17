<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'FoodMarket — Commandez vos plats préférés';
$db = getDB();

$stmt = $db->query("SELECT * FROM restaurants WHERE is_active = 1 ORDER BY note_moyenne DESC");
$restaurants = $stmt->fetchAll();

$cuisines = $db->query("SELECT DISTINCT type_cuisine FROM restaurants WHERE is_active=1 ORDER BY type_cuisine")->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <h1>Vos plats préférés,<br>livrés chez vous 🍽️</h1>
        <p>Des centaines de restaurants à portée de clic. Commandez en quelques secondes.</p>
        <div class="hero-search">
            <svg width="18" height="18" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="text" id="hero-search" placeholder="Rechercher un restaurant...">
            <button class="btn-primary" onclick="syncSearch()">Rechercher</button>
        </div>
    </div>
</section>

<!-- Filters -->
<div class="filters-bar">
    <button class="filter-chip active" data-cuisine="">Tous</button>
    <?php foreach ($cuisines as $c): ?>
        <button class="filter-chip" data-cuisine="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></button>
    <?php endforeach; ?>
    <div style="margin-left:auto;display:flex;gap:.5rem;">
        <select class="filter-select" id="cuisine-filter">
            <option value="">Toutes cuisines</option>
            <?php foreach ($cuisines as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
        </select>
        <select class="filter-select" id="sort-filter">
            <option value="">Trier par</option>
            <option value="note">Meilleures notes</option>
            <option value="delai">Délai de livraison</option>
        </select>
    </div>
</div>

<!-- Restaurant Grid -->
<section class="section">
    <h2 class="section-title">
        🏪 Restaurants disponibles
        <span style="font-family:'DM Sans',sans-serif;font-size:.9rem;font-weight:400;color:#78716C;">(<?= count($restaurants) ?>)</span>
    </h2>

    <?php if (empty($restaurants)): ?>
        <div class="no-results"><h3>Aucun restaurant disponible</h3></div>
    <?php else: ?>
    <div class="restaurants-grid">
        <?php foreach ($restaurants as $r): ?>
        <div class="restaurant-card"
             data-nom="<?= htmlspecialchars($r['nom']) ?>"
             data-cuisine="<?= htmlspecialchars($r['type_cuisine']) ?>"
             data-note="<?= $r['note_moyenne'] ?>"
             data-delai="<?= $r['temps_livraison_estime'] ?>"
             onclick="window.location='restaurant.php?id=<?= $r['id'] ?>'">
            <div class="restaurant-card-img-wrap">
                <img class="restaurant-card-img"
                     src="<?= htmlspecialchars($r['image'] ?? '') ?>"
                     alt="<?= htmlspecialchars($r['nom']) ?>"
                     onerror="this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800'">
                <span class="restaurant-badge"><?= htmlspecialchars($r['type_cuisine']) ?></span>
            </div>
            <div class="restaurant-card-body">
                <div class="restaurant-card-name"><?= htmlspecialchars($r['nom']) ?></div>
                <?php if ($r['description']): ?>
                <p style="font-size:.82rem;color:#78716C;margin:.25rem 0 .6rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    <?= htmlspecialchars($r['description']) ?>
                </p>
                <?php endif; ?>
                <div class="restaurant-card-meta">
                    <span class="restaurant-rating">⭐ <?= number_format($r['note_moyenne'],1) ?> <span>/ 5</span></span>
                    <span>🕐 <?= $r['temps_livraison_estime'] ?> min</span>
                    <?php if ($r['horaires']): ?>
                    <span>🕗 <?= htmlspecialchars($r['horaires']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div id="no-results" class="no-results" style="display:none;">
        <h3>Aucun restaurant trouvé</h3>
        <p>Essayez d'autres termes de recherche</p>
    </div>
</section>

<script>
function syncSearch() {
    const val = document.getElementById('hero-search')?.value;
    const nav = document.getElementById('search-input');
    if (nav && val) { nav.value = val; nav.dispatchEvent(new Event('input')); }
    document.querySelector('.section')?.scrollIntoView({ behavior:'smooth' });
}
document.getElementById('hero-search')?.addEventListener('keydown', e => { if (e.key==='Enter') syncSearch(); });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
