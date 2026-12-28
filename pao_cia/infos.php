<?php
session_start();
require_once 'dbconfig.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Informations Pratiques - Pão & Cia</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
    <ul class="nav-links">
    <div class="logo-container">
        <img src="photos/logosansfond.png" alt="Logo Pão & Cia" class="logo-img">
        <h1 id="logo-title">Pão & Cia</h1>
    </div>
    <li><a href="index.php">Accueil</a></li>
    <li><a href="catalogue.php">Catalogue</a></li>
    <li><a href="infos.php">Information Pratique</a></li>
    <li><a href="commande.php">Commander</a></li>
    <li><a href="commande_client.php" class="active">Mes Commandes</a></li>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="admin.php">🛠️ Dashboard Admin</a></li>
        <?php endif; ?>

        <li class="welcome-msg">Bonjour, <?php echo htmlspecialchars($_SESSION['prenom'] ?? 'Ami'); ?> !</li>
        
        <button onclick="window.location.href='deconnexion.php'">Déconnexion</button>
    <?php else: ?>
        <button onclick="window.location.href='connexion.php'">Connexion</button>
    <button onclick="window.location.href='inscription.php'">Inscription</button>
    <?php endif; ?>
    </ul>
    </nav>

    <header class="boutique-header">
        <h1>Informations Pratiques</h1>
        <p>Tout ce qu'il faut savoir pour nous rendre visite ou commander.</p>
    </header>

    <main class="container">
        <div class="infos-grid">
            <section class="info-card">
                <h2>🕒 Horaires d'ouverture</h2>
                <ul>
                    <li><strong>Lundi - Vendredi :</strong> 07h00 - 19h30</li>
                    <li><strong>Samedi :</strong> 07h30 - 18h00</li>
                    <li><strong>Dimanche :</strong> 08h00 - 13h00</li>
                </ul>
            </section>

            <section class="info-card">
                <h2>📍 Nous trouver</h2>
                <p><strong>Pão & Cia - Boulangerie Artisanale</strong></p>
                <p>12 rue du Pastel de Nata<br>75011 Paris, France</p>
                <p><em>Accès : Métro Parmentier (Ligne 3) ou Oberkampf (Ligne 5, 9).</em></p>
            </section>

            <section class="info-card">
                <h2>🚚 Livraison & Commandes</h2>
                <p>Pour garantir la fraîcheur de nos produits :</p>
                <ul>
                    <li>Commandes en ligne via votre espace client.</li>
                    <li>Paiement s'effectue <strong>uniquement à la livraison</strong>.</li>
                    <li>Zone de livraison : Paris (75) et petite couronne.</li>
                    <li>Délai minimum : 24h à l'avance.</li>
                </ul>
            </section>
        </div>
    </main>

    <footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Pão & Cia</h4>
                <p>L'alliance parfaite entre le savoir-faire boulanger français et la gourmandise portugaise.</p>
            </div>
            <div class="footer-section">
                <h4>Liens utiles</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="catalogue.php">Le Catalogue</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Horaires</h4>
                <p>Lundi - Samedi : 7h30 - 19h30</p>
                <p>Dimanche : 8h00 - 13h00</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 Pão & Cia - Projet Étudiant - Tous droits réservés.
        </div>
    </div>
</footer>

</body>
</html>