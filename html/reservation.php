<?php
session_start();
require_once '../back/db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Lemon – Réservation</title>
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

<!-- ===== MAIN ===== -->
<main>
    <section class="section">
        <h1 class="section-title">Réservation</h1>
        <p class="section-subtitle">Réservez votre table en quelques secondes</p>

        <!-- Success banner (shown via JS after AJAX) -->
        <div id="reservation-success" class="success-banner"></div>

        <div class="reservation-grid">

            <!-- Info -->
            <aside class="reservation-info">
                <h3>Informations pratiques</h3>
                <ul>
                    <li>Ouvert du Lundi au Samedi</li>
                    <li>12h00 – 15h00 (déjeuner)</li>
                    <li>19h00 – 23h00 (dîner)</li>
                    <li>Terrasse disponible en été</li>
                    <li>Parking gratuit à proximité</li>
                    <li>Menus végétariens disponibles</li>
                </ul>
            </aside>

            <!-- Reservation Form -->
            <div>
                <form id="reservation-form" novalidate>
                    <div class="form-group">
                        <label for="res-nom">Nom complet *</label>
                        <input type="text" id="res-nom" name="nom" placeholder="Votre nom">
                        <span class="error-msg" id="res-nom-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="res-email">Email *</label>
                        <input type="email" id="res-email" name="email" placeholder="votre@email.com">
                        <span class="error-msg" id="res-email-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="res-phone">Téléphone</label>
                        <input type="tel" id="res-phone" name="telephone" placeholder="+216 XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label for="res-date">Date *</label>
                        <input type="date" id="res-date" name="date">
                        <span class="error-msg" id="res-date-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="res-time">Heure *</label>
                        <select id="res-time" name="heure">
                            <option value="">-- Choisir une heure --</option>
                            <optgroup label="Déjeuner">
                                <option value="12:00">12:00</option>
                                <option value="12:30">12:30</option>
                                <option value="13:00">13:00</option>
                                <option value="13:30">13:30</option>
                                <option value="14:00">14:00</option>
                            </optgroup>
                            <optgroup label="Dîner">
                                <option value="19:00">19:00</option>
                                <option value="19:30">19:30</option>
                                <option value="20:00">20:00</option>
                                <option value="20:30">20:30</option>
                                <option value="21:00">21:00</option>
                                <option value="21:30">21:30</option>
                            </optgroup>
                        </select>
                        <span class="error-msg" id="res-time-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="res-guests">Nombre de personnes *</label>
                        <select id="res-guests" name="nb_personnes">
                            <option value="">-- Choisir --</option>
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?> personne<?= $i > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                        <span class="error-msg" id="res-guests-err"></span>
                    </div>
                    <div class="form-group">
                        <label for="res-notes">Demandes spéciales</label>
                        <textarea id="res-notes" name="notes" rows="3"
                                  placeholder="Allergie, occasion spéciale…"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Confirmer la réservation
                    </button>
                </form>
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
