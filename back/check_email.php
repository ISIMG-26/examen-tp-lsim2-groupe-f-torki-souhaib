<?php
// ===== back/check_email.php =====
// AJAX endpoint – vérifie si un email est déjà utilisé
header('Content-Type: application/json');
require_once 'db.php';

$email = trim($_GET['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['available' => false, 'error' => 'Email invalide']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$exists = $stmt->fetch();

echo json_encode(['available' => !$exists]);
