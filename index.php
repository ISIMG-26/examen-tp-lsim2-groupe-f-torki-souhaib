<?php
session_start();
require_once 'back/db.php';

// Fetch featured menu items from DB
$stmt = $pdo->query("SELECT * FROM menu_items WHERE featured = 1 LIMIT 4");
$featured = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Lemon – Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ===== HEADER / NAV ===== -->
<header>
    <nav>
        <a href="index.php" class="logo">
            <img src="images/logo.png" alt="Little Lemon Logo">
            <span>Little Lemon</span>
        </a>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="html/menu.php">Menu</a></li>
            <li><a href="html/reservation.php">Réservation</a></li>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <li><a href="html/admin.php">Admin</a></li>
            <?php endif; ?>
            <?php if (isset($_SESSION['user'])): ?>
                <li><a href="back/logout.php">Déconnexion (<?= htmlspecialchars($_SESSION['user']['nom']) ?>)</a></li>
            <?php else: ?>
                <li><a href="html/auth.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
        <button class="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
</header>

<!-- ===== ALERT ===== -->
<div class="alert alert-info">
    🍋 Notre restaurant sera fermé le 1er Janvier. Bonne Année !
    <button class="alert-close" aria-label="Fermer">✕</button>
</div>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-text">
        <h1 id="time-greeting">Bienvenue</h1>
        <h2>chez Little Lemon</h2>
        <p>Un restaurant méditerranéen authentique au cœur de la ville. Savourez nos plats préparés avec les meilleurs ingrédients locaux.</p>
        <a href="html/reservation.php" class="btn btn-primary">Réserver une table</a>
        &nbsp;
        <a href="html/menu.php" class="btn btn-secondary">Voir le menu</a>
    </div>
    <img src="images/hero.jpg" alt="Plats Little Lemon" class="hero-img" onerror="this.src='https://placehold.co/300x300/495E57/F4CE14?text=Little+Lemon'">
</section>

<!-- ===== FEATURED MENU ===== -->
<section class="section">
    <h2 class="section-title">Notre Menu</h2>
    <p class="section-subtitle">Découvrez nos spécialités de la semaine</p>

    <div class="menu-grid">
        <?php if (!empty($featured)): ?>
            <?php foreach ($featured as $item): ?>
            <article class="menu-card" data-category="<?= htmlspecialchars($item['categorie']) ?>">
                <img src="images/<?= htmlspecialchars($item['image'] ?? 'placeholder.jpg') ?>"
                     alt="<?= htmlspecialchars($item['nom']) ?>"
                     onerror="this.src='https://placehold.co/400x200/EDEFEE/495E57?text=<?= urlencode($item['nom']) ?>'">
                <div class="menu-card-body">
                    <h3>
                        <?= htmlspecialchars($item['nom']) ?>
                        <?php if ($item['is_new']): ?>
                            <span class="badge badge-new">Nouveau</span>
                        <?php endif; ?>
                    </h3>
                    <p><?= htmlspecialchars($item['description']) ?></p>
                    <span class="menu-card-price"><?= number_format($item['prix'], 2) ?> TND</span>
                </div>
            </article>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Fallback static cards if DB empty -->
            <article class="menu-card" data-category="starters">
                <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Falafel" alt="Falafel">
                <div class="menu-card-body">
                    <h3>Falafel <span class="badge badge-new">Nouveau</span></h3>
                    <p>Pois chiches, herbes aromatiques, épices orientales.</p>
                    <span class="menu-card-price">12.00 TND</span>
                </div>
            </article>
            <article class="menu-card" data-category="starters">
                <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Calamari" alt="Calamari">
                <div class="menu-card-body">
                    <h3>Calamari Frit <span class="badge badge-popular">Populaire</span></h3>
                    <p>Encornets frais, babeurre, sauce citronnée.</p>
                    <span class="menu-card-price">18.00 TND</span>
                </div>
            </article>
            <article class="menu-card" data-category="salads">
                <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Salade+Pates" alt="Pasta Salad">
                <div class="menu-card-body">
                    <h3>Salade de Pâtes</h3>
                    <p>Laitue fraîche, légumes croquants, mozzarella.</p>
                    <span class="menu-card-price">14.00 TND</span>
                </div>
            </article>
            <article class="menu-card" data-category="salads">
                <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Salade+Grecque" alt="Greek Salad">
                <div class="menu-card-body">
                    <h3>Salade Grecque</h3>
                    <p>Concombres, oignons rouges, feta, olives Kalamata.</p>
                    <span class="menu-card-price">15.00 TND</span>
                </div>
            </article>
        <?php endif; ?>
    </div>

    <div style="text-align:center; margin-top:36px;">
        <a href="html/menu.php" class="btn btn-primary">Voir tout le menu</a>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-grid">
        <div>
            <h4>Little Lemon</h4>
            <p>Restaurant méditerranéen authentique. Saveurs du soleil à chaque bouchée.</p>
        </div>
        <div>
            <h4>Navigation</h4>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="html/menu.php">Menu</a></li>
                <li><a href="html/reservation.php">Réservation</a></li>
                <li><a href="html/auth.php">Connexion</a></li>
            </ul>
        </div>
        <div>
            <h4>Contact</h4>
            <ul>
                <li><a href="#">📍 12 Rue de la Méditerranée, Tunis</a></li>
                <li><a href="tel:+21671000000">📞 +216 71 000 000</a></li>
                <li><a href="mailto:contact@littlelemon.tn">✉️ contact@littlelemon.tn</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Little Lemon. Tous droits réservés.</p>
    </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
