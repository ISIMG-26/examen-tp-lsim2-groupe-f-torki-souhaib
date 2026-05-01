<?php
// ===== back/register.php =====
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/auth.php?tab=register');
    exit;
}

$nom       = trim($_POST['nom']       ?? '');
$email     = trim($_POST['email']     ?? '');
$password  = $_POST['password']  ?? '';
$password2 = $_POST['password2'] ?? '';

// Server-side validation
$errors = [];

if (empty($nom))   $errors[] = 'Nom requis.';
if (empty($email)) $errors[] = 'Email requis.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email invalide.';
if (strlen($password) < 6) $errors[] = 'Mot de passe trop court (minimum 6 caractères).';
if ($password !== $password2) $errors[] = 'Les mots de passe ne correspondent pas.';

if (!empty($errors)) {
    $_SESSION['register_error'] = implode(' ', $errors);
    header('Location: ../html/auth.php?tab=register');
    exit;
}

// Check if email already exists
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['register_error'] = 'Cet email est déjà utilisé.';
    header('Location: ../html/auth.php?tab=register');
    exit;
}

// Insert new user
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, date_inscription) VALUES (?, ?, ?, NOW())");
$stmt->execute([$nom, $email, $hash]);

$userId = $pdo->lastInsertId();

// Auto-login
$_SESSION['user'] = [
    'id'    => $userId,
    'nom'   => $nom,
    'email' => $email,
    'role'  => 'client',
];

header('Location: ../index.php');
exit;