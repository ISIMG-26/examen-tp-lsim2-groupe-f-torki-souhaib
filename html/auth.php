<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit;
}

$login_error    = $_SESSION['login_error']    ?? '';
$register_error = $_SESSION['register_error'] ?? '';
unset($_SESSION['login_error'], $_SESSION['register_error']);

// Determine active tab
$active_tab = isset($_GET['tab']) && $_GET['tab'] === 'register' ? 'register' : 'login';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Lemon – Authentification</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- ===== HEADER / NAV ===== -->
<header>
    <nav>
        <a href="../index.php" class="logo">
            <img src="../images/logo.png" alt="Little Lemon Logo"
                 onerror="this.src='https://placehold.co/50x50/F4CE14/333?text=LL'">
            <span>Little Lemon</span>
        </a>
        <ul>
            <li><a href="../index.php">Accueil</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="reservation.php">Réservation</a></li>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <li><a href="admin.php">Admin</a></li>
            <?php endif; ?>
            <?php if (isset($_SESSION['user'])): ?>
                <li><a href="../back/logout.php">Déconnexion</a></li>
            <?php else: ?>
                <li><a href="auth.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
        <button class="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
</header>

<!-- ===== AUTH FORMS ===== -->
<main>
    <section class="section">
        <div class="form-container">

            <!-- Tabs -->
            <div class="tab-container">
                <button class="tab-btn <?= $active_tab === 'login' ? 'active' : '' ?>" data-tab="tab-login">
                    Connexion
                </button>
                <button class="tab-btn <?= $active_tab === 'register' ? 'active' : '' ?>" data-tab="tab-register">
                    Inscription
                </button>
            </div>

            <!-- ===== LOGIN ===== -->
            <div id="tab-login" class="tab-panel <?= $active_tab === 'login' ? 'active' : '' ?>">
                <h2>Connexion</h2>

                <?php if ($login_error): ?>
                    <div class="alert alert-info" style="margin-bottom:16px;">
                        <?= htmlspecialchars($login_error) ?>
                    </div>
                <?php endif; ?>

                <form id="login-form" action="../back/login.php" method="POST" novalidate>
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="email" id="login-email" name="email"
                               placeholder="votre@email.com" autocomplete="email">
                        <span class="error-msg" id="login-email-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Mot de passe</label>
                        <input type="password" id="login-password" name="password"
                               placeholder="••••••••" autocomplete="current-password">
                        <span class="error-msg" id="login-pwd-err"></span>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Se connecter
                    </button>
                </form>

                <p style="text-align:center; margin-top:16px; font-size:0.9rem; color:#777;">
                    Pas encore de compte ?
                    <a href="#" onclick="switchTab('tab-register')" style="color:var(--secondary); font-weight:700;">S'inscrire</a>
                </p>
            </div>

            <!-- ===== REGISTER ===== -->
            <div id="tab-register" class="tab-panel <?= $active_tab === 'register' ? 'active' : '' ?>">
                <h2>Inscription</h2>

                <?php if ($register_error): ?>
                    <div class="alert alert-info" style="margin-bottom:16px;">
                        <?= htmlspecialchars($register_error) ?>
                    </div>
                <?php endif; ?>

                <form id="register-form" action="../back/register.php" method="POST" novalidate>
                    <div class="form-group">
                        <label for="reg-nom">Nom complet</label>
                        <input type="text" id="reg-nom" name="nom"
                               placeholder="Votre nom" autocomplete="name">
                        <span class="error-msg" id="reg-nom-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="reg-email">Email</label>
                        <input type="email" id="reg-email" name="email"
                               placeholder="votre@email.com" autocomplete="email">
                        <span class="error-msg" id="reg-email-err"></span>
                        <span id="email-availability" class="email-status"></span>
                    </div>
                    <div class="form-group">
                        <label for="reg-password">Mot de passe</label>
                        <input type="password" id="reg-password" name="password"
                               placeholder="Minimum 6 caractères" autocomplete="new-password">
                        <span class="error-msg" id="reg-pwd-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="reg-password2">Confirmer le mot de passe</label>
                        <input type="password" id="reg-password2" name="password2"
                               placeholder="••••••••" autocomplete="new-password">
                        <span class="error-msg" id="reg-pwd2-err"></span>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Créer mon compte
                    </button>
                </form>

                <p style="text-align:center; margin-top:16px; font-size:0.9rem; color:#777;">
                    Déjà un compte ?
                    <a href="#" onclick="switchTab('tab-login')" style="color:var(--secondary); font-weight:700;">Se connecter</a>
                </p>
            </div>

        </div>
    </section>
</main>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-grid">
        <div>
            <h4>Little Lemon</h4>
            <p>Restaurant méditerranéen authentique.</p>
        </div>
        <div>
            <h4>Navigation</h4>
            <ul>
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="reservation.php">Réservation</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Little Lemon. Tous droits réservés.</p>
    </div>
</footer>

<script src="../js/main.js"></script>
<script>
function switchTab(tabId) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelector('[data-tab="' + tabId + '"]').classList.add('active');
    document.getElementById(tabId).classList.add('active');
}
</script>
</body>
</html>
