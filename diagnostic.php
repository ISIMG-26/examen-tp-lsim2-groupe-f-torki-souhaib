<?php
/**
 * ===== Little Lemon – Diagnostic Base de Données =====
 * Ce fichier teste la connexion et affiche des informations détaillées
 * Accès : http://localhost:8000/diagnostic.php
 */

echo "<h1>🔍 Diagnostic Base de Données Little Lemon</h1>";
echo "<hr>";

// Configuration
$config = [
    'host' => 'localhost',
    'db'   => 'little_lemon',
    'user' => 'root',
    'pass' => '',
];

echo "<h2>📋 Configuration</h2>";
echo "<pre>";
echo "Hôte : " . htmlspecialchars($config['host']) . "\n";
echo "Base : " . htmlspecialchars($config['db']) . "\n";
echo "User : " . htmlspecialchars($config['user']) . "\n";
echo "Pass : " . (empty($config['pass']) ? "(vide)" : "***") . "\n";
echo "</pre>";

echo "<h2>🧪 Test 1 : Connexion PDO</h2>";

$dsn = "mysql:host=" . $config['host'] . ";charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass']);
    echo "<p style='color: green;'><strong>✓ Connexion au serveur MySQL réussie !</strong></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>✗ Erreur de connexion :</strong></p>";
    echo "<pre style='background: #fee; padding: 10px; border-left: 3px solid red;'>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";
    echo "<p><strong>Solutions :</strong></p>";
    echo "<ul>";
    echo "<li>Vérifiez que MySQL est démarré dans XAMPP/WAMP</li>";
    echo "<li>Vérifiez le port MySQL (défaut: 3306)</li>";
    echo "<li>Vérifiez l'utilisateur et le mot de passe</li>";
    echo "</ul>";
    die();
}

echo "<h2>🧪 Test 2 : Vérifier la base de données</h2>";

try {
    $stmt = $pdo->query("SHOW DATABASES LIKE 'little_lemon'");
    $db_exists = $stmt->fetch();
    
    if ($db_exists) {
        echo "<p style='color: green;'><strong>✓ Base 'little_lemon' existe !</strong></p>";
    } else {
        echo "<p style='color: orange;'><strong>⚠ Base 'little_lemon' n'existe pas</strong></p>";
        echo "<p><strong>Solution :</strong></p>";
        echo "<ol>";
        echo "<li>Ouvrez phpMyAdmin (http://localhost/phpmyadmin)</li>";
        echo "<li>Importez le fichier <code>database/script.sql</code></li>";
        echo "</ol>";
        die();
    }
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>✗ Erreur :</strong></p>";
    echo "<pre style='background: #fee; padding: 10px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    die();
}

echo "<h2>🧪 Test 3 : Sélectionner la base et vérifier les tables</h2>";

try {
    $pdo->exec("USE little_lemon");
    echo "<p style='color: green;'><strong>✓ Base 'little_lemon' sélectionnée !</strong></p>";
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>✗ Erreur :</strong></p>";
    echo "<pre style='background: #fee; padding: 10px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    die();
}

// Vérifier les tables
$tables = ['utilisateurs', 'categories_menu', 'menu_items', 'reservations'];
echo "<p><strong>Tables requises :</strong></p>";
echo "<ul>";

foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        $exists = $stmt->fetch();
        
        if ($exists) {
            echo "<li style='color: green;'>✓ $table</li>";
        } else {
            echo "<li style='color: red;'>✗ $table (manquante)</li>";
        }
    } catch (Exception $e) {
        echo "<li style='color: red;'>✗ $table (erreur)</li>";
    }
}
echo "</ul>";

echo "<h2>🧪 Test 4 : Connexion complète (comme index.php)</h2>";

try {
    $dsn_complet = "mysql:host=" . $config['host'] . ";dbname=" . $config['db'] . ";charset=utf8mb4";
    $pdo_complet = new PDO($dsn_complet, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "<p style='color: green;'><strong>✓ Connexion complète réussie !</strong></p>";
    echo "<p>Votre application devrait fonctionner maintenant.</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>✗ Erreur :</strong></p>";
    echo "<pre style='background: #fee; padding: 10px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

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
        h1 { color: #495E57; }
        h2 { color: #F4CE14; border-bottom: 2px solid #F4CE14; padding-bottom: 10px; }
        pre { background: #f0f0f0; padding: 10px; border-radius: 5px; }
        ul { line-height: 1.8; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>
</body>
</html>
