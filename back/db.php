<?php
// ===== back/db.php =====
// Connexion PDO à la base de données MySQL

define('DB_HOST', 'localhost');
define('DB_NAME', 'little_lemon');
define('DB_USER', 'root');
define('DB_PASS', '');  // Adapter si nécessaire (WAMP/XAMPP)
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // En production, ne jamais afficher les détails de l'erreur
    http_response_code(500);
    die(json_encode([
        'error' => 'Connexion base de données échouée.',
        'detail' => $e->getMessage()  // Retirer en production
    ]));
}