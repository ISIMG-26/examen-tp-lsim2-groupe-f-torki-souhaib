<?php
// ===== Little Lemon – Vérification PHP Extensions =====
// Accès : http://localhost:8000/check_php.php

echo "<h1>🔍 Vérification des Extensions PHP</h1>";
echo "<hr>";

// Vérifier PDO
echo "<h2>🧪 PDO MySQL</h2>";
if (extension_loaded('pdo_mysql')) {
    echo "<p style='color: green;'><strong>✓ PDO MySQL est activé</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ PDO MySQL n'est PAS activé</strong></p>";
    echo "<p><strong>Solution :</strong></p>";
    echo "<ol>";
    echo "<li>Ouvre <code>C:\\xampp\\php\\php.ini</code></li>";
    echo "<li>Cherche la ligne <code>;extension=pdo_mysql</code></li>";
    echo "<li>Retire le <code>;</code> au début</li>";
    echo "<li>Redémarre Apache dans XAMPP</li>";
    echo "</ol>";
}

// Vérifier MySQLi
echo "<h2>🧪 MySQLi</h2>";
if (extension_loaded('mysqli')) {
    echo "<p style='color: green;'><strong>✓ MySQLi est activé</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ MySQLi n'est PAS activé</strong></p>";
    echo "<p><strong>Solution :</strong></p>";
    echo "<ol>";
    echo "<li>Ouvre <code>C:\\xampp\\php\\php.ini</code></li>";
    echo "<li>Cherche la ligne <code>;extension=mysqli</code></li>";
    echo "<li>Retire le <code>;</code> au début</li>";
    echo "<li>Redémarre Apache dans XAMPP</li>";
    echo "</ol>";
}

// Vérifier PDO en général
echo "<h2>🧪 PDO (général)</h2>";
if (extension_loaded('pdo')) {
    echo "<p style='color: green;'><strong>✓ PDO est activé</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ PDO n'est PAS activé</strong></p>";
}

// Liste des extensions chargées
echo "<hr>";
echo "<h2>📋 Toutes les extensions chargées</h2>";
echo "<div style='background: #f0f0f0; padding: 10px; border-radius: 5px; max-height: 300px; overflow-y: auto;'>";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $ext) {
    echo "<span style='display: inline-block; background: #ddd; padding: 2px 6px; margin: 2px; border-radius: 3px;'>$ext</span>";
}
echo "</div>";

// phpinfo() complet
echo "<hr>";
echo "<h2>📊 phpinfo() complet</h2>";
echo "<p><a href='phpinfo.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Voir phpinfo() complet</a></p>";

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        h1, h2 { color: #495E57; }
        hr { margin: 20px 0; }
        code { background: #f0f0f0; padding: 2px 4px; border-radius: 3px; }
        ol { line-height: 1.8; }
    </style>
</head>
<body>
</body>
</html>
