<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$db   = getDB();
$user = currentUser();

$stmt = $db->prepare("
    SELECT c.*, r.nom AS restaurant_nom
    FROM commandes c
    JOIN restaurants r ON r.id = c.restaurant_id
    WHERE c.user_id = ?
    ORDER BY c.date DESC
");
$stmt->execute([$user['id']]);
$commandes = $stmt->fetchAll();

$statuts = [
    'en_attente'     => ['label'=>'En attente',     'class'=>'badge-attente'],
    'confirmee'      => ['label'=>'Confirmée',      'class'=>'badge-confirmee'],
    'en_preparation' => ['label'=>'En préparation', 'class'=>'badge-preparation'],
    'en_livraison'   => ['label'=>'En livraison',   'class'=>'badge-livraison'],
    'livree'         => ['label'=>'Livrée',         'class'=>'badge-livree'],
    'annulee'        => ['label'=>'Annulée',        'class'=>'badge-annulee'],
];

$steps = ['en_attente','confirmee','en_preparation','en_livraison','livree'];
$stepLabels = ['En attente','Confirmée','En préparation','En livraison','Livrée'];

$pageTitle = 'Mes commandes — FoodMarket';
include __DIR__ . '/includes/header.php';
?>

<div class="orders-container">
    <h1 style="margin-bottom:1.5rem;display:flex;align-items:center;gap:.5rem;">
        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        Mes commandes
        <span style="font-family:'DM Sans',sans-serif;font-size:.9rem;font-weight:400;color:#78716C;">(<?= count($commandes) ?>)</span>
    </h1>

    <?php if (empty($commandes)): ?>
    <div class="no-results">
        <svg width="64" height="64" fill="none" stroke="#D1D5DB" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 1rem"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        <h3>Aucune commande</h3>
        <p>Vous n'avez pas encore passé de commande.</p>
        <a href="/index.php" class="btn-primary" style="display:inline-block;margin-top:1rem;">Découvrir les restaurants</a>
    </div>
    <?php else: ?>

    <?php foreach ($commandes as $cmd):
        $statut     = $statuts[$cmd['statut_livraison']] ?? ['label'=>$cmd['statut_livraison'],'class'=>'badge-attente'];
        $currentIdx = array_search($cmd['statut_livraison'], $steps);

        // Fetch items
        $itemsStmt = $db->prepare("SELECT ci.*, p.nom AS plat_nom FROM commande_items ci JOIN plats p ON p.id=ci.plat_id WHERE ci.commande_id=?");
        $itemsStmt->execute([$cmd['id']]);
        $items = $itemsStmt->fetchAll();
    ?>
    <div class="order-card">
        <div class="order-card-header">
            <div>
                <strong>Commande #<?= $cmd['id'] ?></strong>
                <div style="font-size:.82rem;color:#78716C;margin-top:.2rem;">
                    <?= date('d/m/Y à H:i', strtotime($cmd['date'])) ?> · <?= htmlspecialchars($cmd['restaurant_nom']) ?>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:1rem;">
                <strong style="color:#F97316;"><?= number_format($cmd['total'],3) ?> DT</strong>
                <span class="badge <?= $statut['class'] ?>"><?= $statut['label'] ?></span>
            </div>
        </div>

        <div class="order-card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <p style="font-size:.78rem;font-weight:700;color:#78716C;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;">Plats commandés</p>
                    <ul class="order-items-list">
                        <?php foreach ($items as $item): ?>
                        <li>
                            <span><?= htmlspecialchars($item['plat_nom']) ?> × <?= $item['quantite'] ?></span>
                            <span><?= number_format($item['sous_total'],3) ?> DT</span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <p style="font-size:.78rem;font-weight:700;color:#78716C;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;">Livraison</p>
                    <p style="font-size:.85rem;">📍 <?= htmlspecialchars($cmd['adresse_livraison']) ?></p>
                    <p style="font-size:.85rem;color:#78716C;margin-top:.3rem;">
                        <?php
                        $payLabels = ['carte'=>'💳 Carte bancaire','livraison'=>'💵 À la livraison','mobile_money'=>'📱 Mobile Money'];
                        echo $payLabels[$cmd['mode_paiement']] ?? $cmd['mode_paiement'];
                        ?>
                    </p>
                </div>
            </div>

            <?php if ($cmd['statut_livraison'] !== 'annulee'): ?>
            <div style="margin-top:1.2rem;padding-top:1rem;border-top:1px solid var(--border);">
                <div style="display:flex;align-items:flex-start;position:relative;">
                    <?php foreach ($steps as $idx => $step):
                        $done    = $currentIdx !== false && $idx <= $currentIdx;
                        $current = $currentIdx !== false && $idx === $currentIdx;
                    ?>
                    <div style="flex:1;text-align:center;position:relative;">
                        <?php if ($idx > 0): ?>
                        <div style="position:absolute;top:10px;right:50%;width:100%;height:2px;background:<?= $done ? '#F97316' : '#E7E5E4' ?>;z-index:0;"></div>
                        <?php endif; ?>
                        <div style="width:20px;height:20px;border-radius:50%;background:<?= $done ? '#F97316' : '#E7E5E4' ?>;margin:0 auto;z-index:1;position:relative;display:flex;align-items:center;justify-content:center;border:2px solid <?= $current ? '#EA580C' : 'transparent' ?>;">
                            <?php if ($done): ?>
                            <svg width="10" height="10" fill="none" stroke="white" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <?php endif; ?>
                        </div>
                        <p style="font-size:.68rem;margin-top:.3rem;color:<?= $done ? '#F97316' : '#A8A29E' ?>;font-weight:<?= $current ? '700' : '400' ?>;">
                            <?= $stepLabels[$idx] ?>
                        </p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
