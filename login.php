<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . ($_GET['redirect'] ?? '/index.php'));
    exit;
}

$error     = '';
$activeTab = $_GET['tab'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $db     = getDB();

    if ($action === 'login') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$email || !$password) {
            $error = 'Veuillez remplir tous les champs.';
        } else {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom']     = $user['nom'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];
                $redirect = $_GET['redirect'] ?? ($user['role'] === 'admin' ? '/admin/index.php' : '/index.php');
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect.';
                $activeTab = 'login';
            }
        }
    }

    if ($action === 'register') {
        $nom       = trim($_POST['nom'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $password  = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        $adresse   = trim($_POST['adresse'] ?? '');
        $activeTab = 'register';

        if (!$nom || !$email || !$telephone || !$password) {
            $error = 'Veuillez remplir tous les champs obligatoires.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Adresse email invalide.';
        } elseif (strlen($password) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } elseif ($password !== $password2) {
            $error = 'Les mots de passe ne correspondent pas.';
        } else {
            $check = $db->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'Cet email est déjà utilisé.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins  = $db->prepare("INSERT INTO users (nom,email,telephone,password,role,adresse) VALUES (?,?,?,?,'client',?)");
                $ins->execute([$nom, $email, $telephone, $hash, $adresse ?: null]);
                $_SESSION['user_id'] = (int)$db->lastInsertId();
                $_SESSION['nom']     = $nom;
                $_SESSION['email']   = $email;
                $_SESSION['role']    = 'client';
                header('Location: ' . ($_GET['redirect'] ?? '/index.php'));
                exit;
            }
        }
    }
}

$pageTitle = 'Connexion — FoodMarket';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="font-size:2.5rem;margin-bottom:.5rem;">🍽️</div>
            <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Bienvenue sur FoodMarket</h2>
            <p style="color:#78716C;font-size:.88rem;margin-top:.3rem;">Connectez-vous ou créez un compte pour commander</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="auth-tabs">
            <button class="auth-tab <?= $activeTab === 'login'    ? 'active' : '' ?>" data-target="panel-login">Connexion</button>
            <button class="auth-tab <?= $activeTab === 'register' ? 'active' : '' ?>" data-target="panel-register">Créer un compte</button>
        </div>

        <!-- Login -->
        <div class="auth-panel" id="panel-login" style="display:<?= $activeTab === 'login' ? 'block' : 'none' ?>;">
            <form method="POST" action="/login.php?<?= http_build_query(['redirect' => $_GET['redirect'] ?? '']) ?>">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label class="form-label">Adresse email *</label>
                    <input type="email" name="email" class="form-input" placeholder="votre@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-primary" style="width:100%;padding:.85rem;font-size:1rem;margin-top:.5rem;">
                    Se connecter
                </button>
                <p style="text-align:center;font-size:.78rem;color:#A8A29E;margin-top:1rem;">
                    Démo admin: admin@foodmarket.tn / password
                </p>
            </form>
        </div>

        <!-- Register -->
        <div class="auth-panel" id="panel-register" style="display:<?= $activeTab === 'register' ? 'block' : 'none' ?>;">
            <form method="POST" action="/login.php?tab=register&<?= http_build_query(['redirect' => $_GET['redirect'] ?? '']) ?>">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label class="form-label">Nom complet *</label>
                    <input type="text" name="nom" class="form-input" placeholder="Votre nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Adresse email *</label>
                    <input type="email" name="email" class="form-input" placeholder="votre@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <input type="tel" name="telephone" class="form-input" placeholder="+216 XX XXX XXX" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Adresse de livraison</label>
                    <input type="text" name="adresse" class="form-input" placeholder="Votre adresse" value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password" name="password" class="form-input" placeholder="Minimum 6 caractères" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmer le mot de passe *</label>
                    <input type="password" name="password2" class="form-input" placeholder="Répétez le mot de passe" required>
                </div>
                <button type="submit" class="btn-primary" style="width:100%;padding:.85rem;font-size:1rem;margin-top:.5rem;">
                    Créer mon compte
                </button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
