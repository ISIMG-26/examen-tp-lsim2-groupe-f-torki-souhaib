<?php
// ===== back/update_reservation_status.php =====
// API AJAX pour mettre à jour le statut d'une réservation

header('Content-Type: application/json; charset=utf-8');
session_start();
require_once 'db.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}

// Vérifier que la requête est POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer et valider les données
$reservation_id = isset($_POST['reservation_id']) ? (int)$_POST['reservation_id'] : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';

// Valider l'ID
if ($reservation_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de réservation invalide']);
    exit;
}

// Valider le statut
$valid_statuses = ['en_attente', 'confirmee', 'annulee'];
if (!in_array($status, $valid_statuses, true)) {
    echo json_encode(['success' => false, 'message' => 'Statut invalide']);
    exit;
}

// Vérifier que la réservation existe
$stmt = $pdo->prepare("SELECT id FROM reservations WHERE id = ?");
$stmt->execute([$reservation_id]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Réservation introuvable']);
    exit;
}

// Mettre à jour le statut
try {
    $stmt = $pdo->prepare("UPDATE reservations SET statut = ? WHERE id = ?");
    $stmt->execute([$status, $reservation_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Statut mis à jour',
        'reservation_id' => $reservation_id,
        'new_status' => $status
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}
