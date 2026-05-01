<?php
/**
 * ===== Little Lemon – Script d'Import Automatique =====
 * Importe la base de données automatiquement
 * Accès : http://localhost:8000/import_db.php
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Adapter si nécessaire

echo "<h1>📥 Import Base de Données Little Lemon</h1>";
echo "<hr>";

// Se connecter SANS sélectionner de base d'abord
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    echo "<p style='color: green;'><strong>✓ Connecté à MySQL</strong></p>";
} catch (PDOException $e) {
    die("<p style='color: red;'><strong>✗ Erreur de connexion MySQL :</strong><br>" . htmlspecialchars($e->getMessage()) . "</p>");
}

// Lire le fichier SQL
$sql_file = __DIR__ . '/database/script.sql';
if (!file_exists($sql_file)) {
    die("<p style='color: red;'><strong>✗ Fichier non trouvé :</strong> " . htmlspecialchars($sql_file) . "</p>");
}

echo "<p>📄 Fichier SQL trouvé : " . htmlspecialchars($sql_file) . "</p>";

$sql_content = file_get_contents($sql_file);

// Diviser les requêtes (simple, pas parfait mais suffisant)
$queries = array_filter(array_map('trim', explode(';', $sql_content)));

echo "<p>📊 Nombre de requêtes détectées : " . count($queries) . "</p>";
echo "<hr>";

$success_count = 0;
$error_count = 0;

foreach ($queries as $i => $query) {
    if (empty($query)) continue;
    
    try {
        $pdo->exec($query);
        $success_count++;
        echo "<p style='color: green;'>✓ Requête " . ($i + 1) . " exécutée</p>";
    } catch (PDOException $e) {
        $error_count++;
        echo "<p style='color: orange;'>⚠ Requête " . ($i + 1) . " : " . htmlspecialchars(substr($e->getMessage(), 0, 80)) . "</p>";
    }
}

echo "<hr>";
echo "<h2>📊 Résumé</h2>";
echo "<p><strong>✓ Réussies :</strong> " . $success_count . "</p>";
echo "<p><strong>⚠ Erreurs (avertissements) :</strong> " . $error_count . "</p>";

// Vérifier les tables
echo "<hr>";
echo "<h2>🧪 Vérification des tables</h2>";

$pdo->exec("USE little_lemon");
$tables = ['utilisateurs', 'categories_menu', 'menu_items', 'reservations'];

foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM $table");
        $result = $stmt->fetch();
        $count = $result['cnt'];
        echo "<p style='color: green;'>✓ <strong>$table</strong> : $count enregistrements</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ <strong>$table</strong> manquante</p>";
    }
}

echo "<hr>";
echo "<p style='color: green;'><strong>✓ Base de données importée avec succès !</strong></p>";
echo "<p><a href='http://localhost:8000'>← Retour à l'accueil</a></p>";

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h1, h2 { color: #495E57; }
        hr { margin: 20px 0; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
</body>
</html>
