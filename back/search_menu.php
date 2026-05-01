<?php
// ===== back/search_menu.php =====
// AJAX endpoint – recherche dans le menu
header('Content-Type: application/json');
require_once 'db.php';

$q = trim($_GET['q'] ?? '');

if (empty($q)) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT nom, description, prix, categorie FROM menu_items WHERE nom LIKE ? OR description LIKE ? LIMIT 10");
$like = '%' . $q . '%';
$stmt->execute([$like, $like]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
