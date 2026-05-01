<?php
// ===== back/login.php =====
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/auth.php');
    exit;
}

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';

// Basic server-side validation
if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Veuillez remplir tous les champs.';
    header('Location: ../html/auth.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_error'] = 'Format email invalide.';
    header('Location: ../html/auth.php');
    exit;
}

// Fetch user from DB
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['mot_de_passe'])) {
    // Successful login
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'nom'   => $user['nom'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];
    header('Location: ../index.php');
    exit;
} else {
    $_SESSION['login_error'] = 'Email ou mot de passe incorrect.';
    header('Location: ../html/auth.php');
    exit;
}
