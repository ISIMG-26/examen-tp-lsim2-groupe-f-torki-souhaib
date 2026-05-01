<?php
session_start();
require_once '../back/db.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    $_SESSION['admin_error'] = 'Accès refusé. Administrateur requis.';
    header('Location: ../index.php');
    exit;
}

// Récupérer toutes les réservations
$stmt = $pdo->query("
    SELECT r.id, r.nom, r.email, r.telephone, r.date_reservation, r.heure, 
           r.nb_personnes, r.notes, r.statut, r.date_creation, u.nom AS utilisateur_nom
    FROM reservations r
    LEFT JOIN utilisateurs u ON r.utilisateur_id = u.id
    ORDER BY r.date_reservation DESC, r.heure DESC
");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Lemon – Administration</title>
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
            <li><a href="admin.php" class="active">Admin</a></li>
            <?php if (isset($_SESSION['user'])): ?>
                <li><a href="../back/logout.php">Déconnexion (<?= htmlspecialchars($_SESSION['user']['nom']) ?>)</a></li>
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
        <h1 class="section-title">Gestion des Réservations</h1>
        <p class="section-subtitle">Administrez toutes les réservations du restaurant</p>

        <!-- Notifications -->
        <div id="admin-notification" class="notification hidden"></div>

        <!-- Tableau des réservations -->
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Personnes</th>
                        <th>Notes</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($reservations) > 0): ?>
                        <?php foreach ($reservations as $res): ?>
                            <tr class="reservation-row" data-res-id="<?= $res['id'] ?>">
                                <td><?= htmlspecialchars($res['id']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($res['nom']) ?></strong>
                                    <?php if ($res['utilisateur_nom']): ?>
                                        <br><small>(<?= htmlspecialchars($res['utilisateur_nom']) ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($res['email']) ?></td>
                                <td><?= htmlspecialchars($res['telephone'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($res['date_reservation']) ?></td>
                                <td><?= htmlspecialchars($res['heure']) ?></td>
                                <td><?= htmlspecialchars($res['nb_personnes']) ?></td>
                                <td class="notes-cell">
                                    <?= $res['notes'] ? htmlspecialchars(substr($res['notes'], 0, 40)) . '...' : '-' ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= $res['statut'] ?>">
                                        <?= ucfirst(str_replace('_', ' ', $res['statut'])) ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <select class="status-select" data-res-id="<?= $res['id'] ?>" data-current-status="<?= $res['statut'] ?>">
                                        <option value="">-- Changer --</option>
                                        <option value="confirmee" <?= $res['statut'] === 'confirmee' ? 'selected' : '' ?>>Confirmer</option>
                                        <option value="annulee" <?= $res['statut'] === 'annulee' ? 'selected' : '' ?>>Annuler</option>
                                        <option value="en_attente" <?= $res['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center">Aucune réservation trouvée.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- ===== FOOTER ===== -->
<footer>
    <p>&copy; 2026 Little Lemon. Tous droits réservés.</p>
</footer>

<!-- ===== SCRIPTS ===== -->
<script src="../js/main.js"></script>
<script>
    // Gestion des changements de statut
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const reservationId = this.dataset.resId;
            const newStatus = this.value;
            
            if (!newStatus) return;
            
            updateReservationStatus(reservationId, newStatus);
        });
    });

    function updateReservationStatus(resId, status) {
        fetch('../back/update_reservation_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'reservation_id=' + resId + '&status=' + status
        })
        .then(response => response.json())
        .then(data => {
            const notif = document.getElementById('admin-notification');
            if (data.success) {
                notif.className = 'notification success visible';
                notif.textContent = '✓ Statut mis à jour avec succès !';
                
                // Mettre à jour le badge visuellement
                const row = document.querySelector(`tr[data-res-id="${resId}"]`);
                if (row) {
                    const badge = row.querySelector('.status-badge');
                    badge.className = 'status-badge status-' + status;
                    badge.textContent = status.replace(/_/g, ' ').charAt(0).toUpperCase() + status.slice(1);
                }
            } else {
                notif.className = 'notification error visible';
                notif.textContent = '✗ Erreur : ' + (data.message || 'Impossible de mettre à jour');
            }
            
            // Masquer la notification après 4s
            setTimeout(() => {
                notif.classList.add('hidden');
            }, 4000);
        })
        .catch(error => {
            console.error('Erreur:', error);
            const notif = document.getElementById('admin-notification');
            notif.className = 'notification error visible';
            notif.textContent = '✗ Erreur réseau';
            setTimeout(() => {
                notif.classList.add('hidden');
            }, 4000);
        });
    }
</script>

</body>
</html>
