<?php
/**
 * ===== Little Lemon – Plan de Test Complet =====
 * Accès : http://localhost:8000/test-plan.php
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Lemon – Plan de Test</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Trebuchet MS', sans-serif;
            background: #EDEFEE;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background: #495E57;
            color: #F4CE14;
            padding: 30px;
            text-align: center;
        }
        
        header h1 {
            font-size: 2rem;
            margin-bottom: 5px;
        }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .test-section {
            background: white;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .section-header {
            background: #495E57;
            color: white;
            padding: 20px;
            font-size: 1.3rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .section-number {
            background: #F4CE14;
            color: #333;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .section-content {
            padding: 25px;
        }
        
        .test-item {
            margin-bottom: 25px;
            padding: 15px;
            background: #f9f9f9;
            border-left: 4px solid #F4CE14;
            border-radius: 5px;
        }
        
        .test-item h4 {
            color: #495E57;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .test-item p {
            margin: 8px 0;
            font-size: 0.95rem;
        }
        
        .test-item strong {
            color: #495E57;
        }
        
        .box {
            background: white;
            border: 2px solid #ddd;
            border-radius: 5px;
            padding: 12px;
            margin: 8px 0;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        
        .box.success {
            border-left: 4px solid #2ecc71;
            background: #f0fdf4;
        }
        
        .box.error {
            border-left: 4px solid #e74c3c;
            background: #fef2f2;
        }
        
        .box.info {
            border-left: 4px solid #3498db;
            background: #eff6ff;
        }
        
        .checklist {
            list-style: none;
            margin: 10px 0;
        }
        
        .checklist li {
            padding: 8px 0;
            padding-left: 30px;
            position: relative;
        }
        
        .checklist li:before {
            content: "☐";
            position: absolute;
            left: 0;
            font-size: 1.2rem;
            color: #F4CE14;
        }
        
        .link-btn {
            display: inline-block;
            background: #F4CE14;
            color: #333;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px 5px 5px 0;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .link-btn:hover {
            background: #495E57;
            color: #F4CE14;
        }
        
        .link-btn.secondary {
            background: #495E57;
            color: #F4CE14;
        }
        
        .link-btn.secondary:hover {
            background: #F4CE14;
            color: #333;
        }
        
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
            padding: 12px;
            border-radius: 5px;
            margin: 10px 0;
        }
        
        .tip {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            color: #0c5460;
            padding: 12px;
            border-radius: 5px;
            margin: 10px 0;
        }
        
        footer {
            background: #495E57;
            color: #F4CE14;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
        
        .quick-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<header>
    <h1>🍋 Little Lemon – Plan de Test Complet</h1>
    <p>Guide de test étape par étape pour valider toutes les fonctionnalités</p>
</header>

<div class="container">
    
    <!-- QUICK LINKS -->
    <div class="quick-links">
        <a href="http://localhost:8000" class="link-btn">🏠 Accueil</a>
        <a href="http://localhost:8000/html/menu.php" class="link-btn">🍽️ Menu</a>
        <a href="http://localhost:8000/html/reservation.php" class="link-btn">📅 Réservation</a>
        <a href="http://localhost:8000/html/auth.php" class="link-btn">🔑 Connexion</a>
        <a href="http://localhost:8000/html/admin.php" class="link-btn secondary">⚙️ Admin</a>
    </div>

    <!-- TEST 1 : PAGE ACCUEIL -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">1</div>
            <div>Page d'Accueil</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Affichage général</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Ouvre http://localhost:8000</li>
                    <li>Attends le chargement complet</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Logo "Little Lemon" en haut<br>
                    ✓ Navigation (Accueil, Menu, Réservation, Connexion)<br>
                    ✓ Section HERO avec image et titre<br>
                    ✓ Section "Menu Vedette" avec 4 plats<br>
                    ✓ Footer avec informations<br>
                    ✓ Couleurs : jaune (#F4CE14) et vert foncé (#495E57)
                </div>
                <p><strong>Si ça marche pas :</strong></p>
                <div class="box error">
                    ✗ Erreur JSON connexion DB → Exécute import_db.php<br>
                    ✗ Page blanche → Vérifiez les permissions du dossier<br>
                    ✗ CSS manquant → Vérifiez que css/style.css existe
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Navigation</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Clique sur "Menu" → Doit aller à menu.php</li>
                    <li>Clique sur "Réservation" → Doit aller à reservation.php</li>
                    <li>Clique sur "Connexion" → Doit aller à auth.php</li>
                </ul>
            </div>

            <div class="test-item">
                <h4>✅ Alert banner</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>En haut de page, tu dois voir une alerte jaune</li>
                    <li>Clique sur le bouton "✕" pour la fermer</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Alert disappears with smooth animation<br>
                    ✓ Page ne se recharge pas (JS natif)
                </div>
            </div>
        </div>
    </div>

    <!-- TEST 2 : PAGE MENU -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">2</div>
            <div>Page Menu (Filtres + Recherche AJAX)</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Affichage du menu</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va à http://localhost:8000/html/menu.php</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Liste de boutons : "Tous", "Entrées", "Salades", "Plats", "Desserts", "Boissons"<br>
                    ✓ Grille de plats (cartes avec image, nom, prix)<br>
                    ✓ Champ de recherche en haut<br>
                    ✓ Au moins 15-20 plats affichés
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Filtres par catégorie</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Clique sur "Entrées" → Doit afficher que les entrées</li>
                    <li>Clique sur "Salades" → Doit afficher que les salades</li>
                    <li>Clique sur "Tous" → Doit afficher tout</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Les cartes disparaissent/apparaissent en smooth animation<br>
                    ✓ Bouton actif change de couleur (jaune)<br>
                    ✓ Pas de rechargement de page
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Recherche AJAX en temps réel</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Clique dans le champ de recherche</li>
                    <li>Tape "falafel" → Doit afficher que "Falafel"</li>
                    <li>Efface et tape "pâtes" → Doit afficher les plats avec pâtes</li>
                    <li>Efface → Doit réafficher tous les plats</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Les résultats changent EN TEMPS RÉEL (sans bouton submit)<br>
                    ✓ Appel AJAX dans la console (F12 → Network)<br>
                    ✓ Pas de rechargement de page
                </div>
                <div class="tip">
                    💡 Ouvre F12 → Console → Network pour voir les appels fetch()
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Recherche - Cas limites</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Tape "zzzzzzzzz" (inexistant) → Doit afficher "Aucun résultat"</li>
                    <li>Tape espace/vide → Doit réafficher tous</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- TEST 3 : PAGE RÉSERVATION -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">3</div>
            <div>Page Réservation (Formulaire + AJAX)</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Affichage du formulaire</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va à http://localhost:8000/html/reservation.php</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Formulaire avec champs : Nom, Email, Téléphone, Date, Heure, Personnes, Notes<br>
                    ✓ Bouton "Réserver" en jaune<br>
                    ✓ Section infos pratiques à gauche (horaires, etc.)
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Validation client-side (JS)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Clique sur "Réserver" SANS remplir les champs</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Messages d'erreur rouges sous chaque champ requis<br>
                    ✓ Exemple : "Veuillez entrer un email valide"<br>
                    ✓ Pas d'envoi au serveur (JS valide avant)
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Soumission valide - AJAX</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Remplis le formulaire :</li>
                </ul>
                <div class="box info">
                    Nom: Ahmed Ben Ali<br>
                    Email: test@example.com<br>
                    Téléphone: +216 20 123 456<br>
                    Date: 2026-05-20<br>
                    Heure: 19:30<br>
                    Personnes: 4<br>
                    Notes: Table en terrasse si possible
                </div>
                <ul class="checklist">
                    <li>Clique "Réserver"</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Bandeau vert "✓ Réservation confirmée !"<br>
                    ✓ Formulaire redevient vide<br>
                    ✓ Pas de rechargement de page (AJAX)<br>
                    ✓ Réservation enregistrée en BD
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Vérifier que la réservation est en BD</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Ouvre phpMyAdmin</li>
                    <li>Va sur base "little_lemon"</li>
                    <li>Table "reservations" → Clique sur les données</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ La nouvelle réservation y est<br>
                    ✓ Champs remplis correctement<br>
                    ✓ Statut = "en_attente" par défaut
                </div>
            </div>
        </div>
    </div>

    <!-- TEST 4 : PAGE AUTHENTIFICATION -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">4</div>
            <div>Page Authentification (Connexion + Inscription)</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Affichage des tabs</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va à http://localhost:8000/html/auth.php</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Deux tabs : "Connexion" et "Inscription"<br>
                    ✓ Tab "Connexion" actif par défaut<br>
                    ✓ Formulaires avec champs appropriés
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Connexion correcte (Admin)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Remplis :</li>
                </ul>
                <div class="box info">
                    Email: admin@littlelemon.tn<br>
                    Mot de passe: admin123
                </div>
                <ul class="checklist">
                    <li>Clique "Se connecter"</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Redirection vers index.php<br>
                    ✓ Nav change : "Déconnexion (Admin Little Lemon)" apparaît<br>
                    ✓ Lien "Admin" visible dans la nav
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Connexion échouée</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Déconnecte-toi d'abord (clique "Déconnexion")</li>
                    <li>Va à auth.php</li>
                    <li>Rentre un mauvais email/password</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box error">
                    ✓ Message d'erreur rouge<br>
                    ✓ Message: "Email ou mot de passe incorrect"<br>
                    ✓ Redirige vers auth.php (pas accès)
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Inscription nouvel utilisateur</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Clique sur tab "Inscription"</li>
                    <li>Remplis :</li>
                </ul>
                <div class="box info">
                    Nom: Sana Trabelsi<br>
                    Email: sana.test@example.tn<br>
                    Mot de passe: password123<br>
                    Confirmer: password123
                </div>
                <ul class="checklist">
                    <li>Clique "S'inscrire"</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Message "✓ Inscription réussie !"<br>
                    ✓ Redirection vers auth.php<br>
                    ✓ Tab "Connexion" actif<br>
                    ✓ Utilisateur créé en BD
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Inscription avec erreurs</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Essaie de t'inscrire avec un email qui existe</li>
                    <li>Remplis un email invalid (sans @)</li>
                    <li>Remplis des mots de passe différents</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box error">
                    ✓ Messages d'erreur spécifiques<br>
                    ✓ Exemple: "Email déjà utilisé" ou "Emails ne correspondent pas"
                </div>
            </div>
        </div>
    </div>

    <!-- TEST 5 : PAGE ADMIN -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">5</div>
            <div>Page Admin (Gestion Réservations)</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Accès Admin (authentification)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va à http://localhost:8000/html/admin.php SANS te connecter</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box error">
                    ✓ Redirection vers index.php<br>
                    ✓ Message d'erreur (si session existe)
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Affichage du tableau</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Connecte-toi en tant qu'admin</li>
                    <li>Clique sur "Admin" dans la nav (ou va à admin.php)</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Tableau avec colonnes : ID, Nom, Email, Téléphone, Date, Heure, Personnes, Notes, Statut, Actions<br>
                    ✓ Toutes tes réservations affichées<br>
                    ✓ Badges colorés pour les statuts : Orange (attente), Vert (confirmée), Rouge (annulée)
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Changer le statut (AJAX)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Pour une réservation, clique sur le dropdown "Changer"</li>
                    <li>Sélectionne "Confirmer"</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Bandeau vert "✓ Statut mis à jour avec succès !"<br>
                    ✓ Badge change immédiatement (devient vert)<br>
                    ✓ Pas de rechargement de page (AJAX)<br>
                    ✓ Dropdown revient à "-- Changer --"
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Vérifier la mise à jour en BD</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Ouvre phpMyAdmin</li>
                    <li>Table "reservations" → Clique sur les données</li>
                    <li>Trouve la réservation que tu viens de modifier</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Champ "statut" = "confirmee"<br>
                    ✓ La BD est à jour
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Tester tous les statuts</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Change une réservation en "Annulée"</li>
                    <li>Change une autre en "En attente"</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Badges changent de couleur instantanément<br>
                    ✓ Notifications apparaissent<br>
                    ✓ Pas d'erreurs
                </div>
            </div>
        </div>
    </div>

    <!-- TEST 6 : SÉCURITÉ & VALIDATION -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">6</div>
            <div>Sécurité & Validation</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Protection XSS (htmlspecialchars)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va à la page réservation</li>
                    <li>Remplis le champ Nom avec : &lt;script&gt;alert('XSS')&lt;/script&gt;</li>
                    <li>Soumet le formulaire</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Aucune alert/pop-up<br>
                    ✓ Le texte s'affiche littéralement (comme du texte normal)<br>
                    ✓ Pas d'exécution de code
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Protection Injection SQL (requêtes préparées)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va à menu.php</li>
                    <li>Dans la recherche, tape : ' OR '1'='1</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Pas de résultats anormaux<br>
                    ✓ Affiche juste "Aucun résultat"<br>
                    ✓ Requête sécurisée par PDO
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Mots de passe hashés (password_hash)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Ouvre phpMyAdmin</li>
                    <li>Table "utilisateurs"</li>
                    <li>Regarde la colonne "mot_de_passe"</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Pas de mots de passe en clair<br>
                    ✓ Tous les mots de passe commencent par "$2y$" (bcrypt)<br>
                    ✓ Exemple: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
                </div>
            </div>
        </div>
    </div>

    <!-- TEST 7 : AJAX & PERFORMANCE -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">7</div>
            <div>AJAX & Performance</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Vérifier les appels AJAX (Console)</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Ouvre F12 (Developer Tools)</li>
                    <li>Va à l'onglet "Network"</li>
                    <li>Va sur menu.php</li>
                    <li>Tape quelque chose dans la recherche</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box info">
                    ✓ Un appel fetch() vers back/search_menu.php<br>
                    ✓ Type: XHR (XMLHttpRequest)<br>
                    ✓ Status: 200 OK<br>
                    ✓ Response: JSON avec les résultats
                </div>
                <div class="tip">
                    💡 Ouvre F12 → Console → Tape dans la recherche → Regarde Network
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Pas de rechargement de page</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va sur reservation.php</li>
                    <li>Remplis et valide une réservation</li>
                    <li>Regarde la barre d'adresse (URL)</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ L'URL reste la même (http://localhost:8000/html/reservation.php)<br>
                    ✓ Page ne se recharge pas<br>
                    ✓ Banneau de succès apparaît
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Débounce sur la recherche</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Va sur menu.php</li>
                    <li>Ouvre F12 → Network</li>
                    <li>Tape rapidement "falafelfalafel"</li>
                    <li>Compte les appels réseau</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Peu d'appels réseau (pas un par caractère)<br>
                    ✓ Débounce fonctionne (attente 300ms)<br>
                    ✓ Pas de surcharge serveur
                </div>
            </div>
        </div>
    </div>

    <!-- TEST 8 : CSS & RESPONSIVE -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">8</div>
            <div>CSS & Design</div>
        </div>
        <div class="section-content">
            <div class="test-item">
                <h4>✅ Charte graphique</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Visite toutes les pages</li>
                    <li>Regarde les couleurs</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Couleur primaire (jaune #F4CE14) : boutons, accents<br>
                    ✓ Couleur secondaire (vert #495E57) : header, footer<br>
                    ✓ Fond clair (#EDEFEE)<br>
                    ✓ Cohérence sur toutes les pages
                </div>
            </div>

            <div class="test-item">
                <h4>✅ Responsive design</h4>
                <p><strong>À faire :</strong></p>
                <ul class="checklist">
                    <li>Ouvre F12</li>
                    <li>Clique sur l'icon "Toggle device toolbar" (mode mobile)</li>
                    <li>Teste sur iPhone, iPad, écran large</li>
                </ul>
                <p><strong>Tu dois voir :</strong></p>
                <div class="box success">
                    ✓ Menu hamburger sur petit écran<br>
                    ✓ Grille responsive (moins de colonnes)<br>
                    ✓ Tableau scrollable sur petit écran<br>
                    ✓ Aucun débordement de texte
                </div>
            </div>
        </div>
    </div>

    <!-- RÉSUMÉ FINAL -->
    <div class="test-section">
        <div class="section-header">
            <div class="section-number">✅</div>
            <div>Résumé des Tests</div>
        </div>
        <div class="section-content">
            <div class="box success">
                <h3>Si TOUS les tests sont ✓ verts :</h3>
                <p>🎉 Ton application est <strong>prête pour la production !</strong></p>
                <ul style="margin-top: 15px;">
                    <li>✓ Toutes les fonctionnalités marchent</li>
                    <li>✓ Sécurité implémentée (XSS, injection SQL)</li>
                    <li>✓ AJAX fonctionne sans rechargement</li>
                    <li>✓ Base de données synchronisée</li>
                    <li>✓ Design cohérent et responsive</li>
                </ul>
            </div>

            <div class="warning" style="margin-top: 20px;">
                <h3>⚠️ En cas d'erreur :</h3>
                <p style="margin-top: 10px;">
                    1. Vérifie les messages d'erreur précis (F12 Console)<br>
                    2. Regarde les logs du serveur : <code>http://localhost:8000/diagnostic.php</code><br>
                    3. Vérifie phpMyAdmin que les données sont bien en BD
                </p>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <p style="font-size: 1.2rem; color: #495E57;">
                    <strong>Besoin d'aide ? Consulte les fichiers de code :</strong>
                </p>
                <div style="margin-top: 15px;">
                    <a href="../back/db.php" class="link-btn secondary">back/db.php</a>
                    <a href="../html/menu.php" class="link-btn secondary">html/menu.php</a>
                    <a href="../html/reservation.php" class="link-btn secondary">html/reservation.php</a>
                    <a href="../html/admin.php" class="link-btn secondary">html/admin.php</a>
                    <a href="../css/style.css" class="link-btn secondary">css/style.css</a>
                    <a href="../js/main.js" class="link-btn secondary">js/main.js</a>
                </div>
            </div>
        </div>
    </div>

</div>

<footer>
    <p>🍋 Little Lemon – Plan de test complet</p>
    <p>PHP natif • MySQL • JavaScript natif • CSS natif</p>
</footer>

</body>
</html>
