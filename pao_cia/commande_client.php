<?php
session_start();
require_once 'dbconfig.php';

// SÉCURITÉ : Redirection si non connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupération des commandes de l'utilisateur
$sql = "SELECT * FROM COMMANDE WHERE id_utilisateur = ? ORDER BY date_commande DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res_commandes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes - Pão & Cia</title>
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

    <main class="container">
        <header style="margin-top: 40px;">
            <h1>Suivi de mes commandes</h1>
            <p>Retrouvez ici l'état de vos délices en préparation.</p>
        </header>

        <div class="user-orders-container">
            <?php if ($res_commandes->num_rows > 0): ?>
                <?php while($cmd = $res_commandes->fetch_assoc()): 
                    $id_c = $cmd['id_commande'];
                    // Récupération des produits pour chaque commande
                    $details = $conn->query("SELECT LC.*, P.nom FROM LIGNE_COMMANDE LC 
                                            JOIN PRODUIT P ON LC.id_produit = P.id_produit 
                                            WHERE LC.id_commande = $id_c");
                ?>
                    <div class="user-order-card">
                        <div class="order-header">
                            <span class="order-id">Commande #<?= $id_c ?></span>
                            <span class="order-date"><?= date('d/m/Y', strtotime($cmd['date_commande'])) ?></span>
                            <span class="status-badge status-<?= strtolower(str_replace(' ', '', $cmd['statut'])) ?>">
                                <?= $cmd['statut'] ?>
                            </span>
                        </div>
                        
                        <div class="order-content">
                            <ul class="order-items-list">
                                <?php $total = 0; while($item = $details->fetch_assoc()): 
                                    $sub = $item['prix_unitaire'] * $item['quantite'];
                                    $total += $sub;
                                ?>
                                    <li><?= $item['quantite'] ?>x <?= htmlspecialchars($item['nom']) ?> <span><?= number_format($sub, 2) ?> €</span></li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                        
                        <div class="order-footer">
                            <strong>Total à payer à la livraison : <?= number_format($total, 2) ?> €</strong>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-content">
                    <p>Vous n'avez pas encore passé de commande. <a href="commande.php" style="color:var(--couleur-secondaire);">Commencez vos achats ici !</a></p>
                </div>
            <?php endif; ?>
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

    <script src="script.js"></script>
</body>
</html>