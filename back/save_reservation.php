<?php
// ===== back/save_reservation.php =====
// AJAX endpoint – enregistre une réservation
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$nom         = trim($_POST['nom']         ?? '');
$email       = trim($_POST['email']       ?? '');
$telephone   = trim($_POST['telephone']   ?? '');
$date        = trim($_POST['date']        ?? '');
$heure       = trim($_POST['heure']       ?? '');
$nb_personnes = intval($_POST['nb_personnes'] ?? 0);
$notes       = trim($_POST['notes']       ?? '');

// Server-side validation
if (empty($nom) || empty($email) || empty($date) || empty($heure) || $nb_personnes < 1) {
    echo json_encode(['success' => false, 'error' => 'Champs obligatoires manquants.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Email invalide.']);
    exit;
}

// Insert reservation
$stmt = $pdo->prepare("
    INSERT INTO reservations (nom, email, telephone, date_reservation, heure, nb_personnes, notes, date_creation)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");
$stmt->execute([$nom, $email, $telephone, $date, $heure, $nb_personnes, $notes]);

echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
