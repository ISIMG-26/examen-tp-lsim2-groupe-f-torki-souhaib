<?php
session_start();
require_once '../back/db.php';

// GET filter by category
$category = isset($_GET['cat']) ? $_GET['cat'] : 'all';

if ($category !== 'all') {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE categorie = ?");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT * FROM menu_items");
}
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get distinct categories for filter bar
$cats = $pdo->query("SELECT DISTINCT categorie FROM menu_items")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Lemon – Menu</title>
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

<!-- ===== MAIN CONTENT ===== -->
<main>
    <section class="section">
        <h1 class="section-title">Notre Menu</h1>
        <p class="section-subtitle">Tous nos plats préparés avec des ingrédients frais et locaux</p>

        <!-- Search bar (AJAX) -->
        <div class="search-bar">
            <input type="text" id="menu-search" placeholder="Rechercher un plat…" autocomplete="off">
        </div>
        <div id="search-results"></div>

        <!-- Category filter buttons -->
        <div class="filter-bar">
            <button class="filter-btn <?= $category === 'all' ? 'active' : '' ?>" data-filter="all">Tout</button>
            <?php foreach ($cats as $cat): ?>
            <button class="filter-btn <?= $category === $cat ? 'active' : '' ?>"
                    data-filter="<?= htmlspecialchars($cat) ?>">
                <?= htmlspecialchars(ucfirst($cat)) ?>
            </button>
            <?php endforeach; ?>
            <!-- Fallback static filters if DB empty -->
            <?php if (empty($cats)): ?>
            <button class="filter-btn" data-filter="starters">Entrées</button>
            <button class="filter-btn" data-filter="salads">Salades</button>
            <button class="filter-btn" data-filter="mains">Plats</button>
            <button class="filter-btn" data-filter="desserts">Desserts</button>
            <?php endif; ?>
        </div>

        <!-- Menu grid -->
        <div class="menu-grid">
            <?php if (!empty($items)): ?>
                <?php foreach ($items as $item): ?>
                <article class="menu-card" data-category="<?= htmlspecialchars($item['categorie']) ?>">
                    <img src="../images/<?= htmlspecialchars($item['image'] ?? 'placeholder.jpg') ?>"
                         alt="<?= htmlspecialchars($item['nom']) ?>"
                         onerror="this.src='https://placehold.co/400x200/EDEFEE/495E57?text=<?= urlencode($item['nom']) ?>'">
                    <div class="menu-card-body">
                        <h3>
                            <?= htmlspecialchars($item['nom']) ?>
                            <?php if (!empty($item['is_new'])): ?>
                                <span class="badge badge-new">Nouveau</span>
                            <?php endif; ?>
                        </h3>
                        <p><?= htmlspecialchars($item['description']) ?></p>
                        <span class="menu-card-price"><?= number_format($item['prix'], 2) ?> TND</span>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Static fallback cards -->
                <article class="menu-card" data-category="starters">
                    <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Falafel" alt="Falafel">
                    <div class="menu-card-body">
                        <h3>Falafel <span class="badge badge-new">Nouveau</span></h3>
                        <p>Pois chiches, herbes fraîches, épices.</p>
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
                    <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Pates" alt="Pasta Salad">
                    <div class="menu-card-body">
                        <h3>Salade de Pâtes</h3>
                        <p>Laitue, légumes, mozzarella.</p>
                        <span class="menu-card-price">14.00 TND</span>
                    </div>
                </article>
                <article class="menu-card" data-category="salads">
                    <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Grecque" alt="Greek Salad">
                    <div class="menu-card-body">
                        <h3>Salade Grecque</h3>
                        <p>Concombres, oignons, feta, olives.</p>
                        <span class="menu-card-price">15.00 TND</span>
                    </div>
                </article>
                <article class="menu-card" data-category="mains">
                    <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Grille" alt="Grillades">
                    <div class="menu-card-body">
                        <h3>Grillade Méditerranéenne</h3>
                        <p>Poulet mariné, légumes grillés, riz pilaf.</p>
                        <span class="menu-card-price">28.00 TND</span>
                    </div>
                </article>
                <article class="menu-card" data-category="desserts">
                    <img src="https://placehold.co/400x200/EDEFEE/495E57?text=Baklawa" alt="Baklawa">
                    <div class="menu-card-body">
                        <h3>Baklawa au Miel</h3>
                        <p>Pâte filo, pistaches, sirop de miel.</p>
                        <span class="menu-card-price">8.00 TND</span>
                    </div>
                </article>
            <?php endif; ?>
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
        <div>
            <h4>Contact</h4>
            <ul>
                <li><a href="#">📍 12 Rue de la Méditerranée, Tunis</a></li>
                <li><a href="tel:+21671000000">📞 +216 71 000 000</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Little Lemon. Tous droits réservés.</p>
    </div>
</footer>

<script src="../js/main.js"></script>
</body>
</html>
