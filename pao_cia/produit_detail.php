<?php
session_start();
require_once 'dbconfig.php';

// 1. Récupération de l'ID via l'URL
$id_produit = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_produit <= 0) {
    header('Location: catalogue.php');
    exit();
}

// 2. Requête pour obtenir les infos du produit et sa catégorie
$stmt = $conn->prepare("SELECT P.*, C.nom as cat_nom FROM PRODUIT P 
                        JOIN CATEGORIE C ON P.id_categorie = C.id_categorie 
                        WHERE P.id_produit = ?");
$stmt->bind_param("i", $id_produit);
$stmt->execute();
$result = $stmt->get_result();
$produit = $result->fetch_assoc();

if (!$produit) {
    die("Produit introuvable.");
}

// 3. Récupération des allergènes associés
$sql_all = "SELECT A.nom_allergene FROM ALLERGENE A 
            JOIN PRODUIT_ALLERGENES PA ON A.id_allergene = PA.id_a 
            WHERE PA.id_p = ?";
$stmt_all = $conn->prepare($sql_all);
$stmt_all->bind_param("i", $id_produit);
$stmt_all->execute();
$res_all = $stmt_all->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produit['nom']) ?> - Pão & Cia</title>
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
        <div class="product-detail-layout">
            <div class="detail-image">
                <img src="photos/<?= htmlspecialchars($produit['photo']); ?>" alt="<?= htmlspecialchars($produit['nom']); ?>">
            </div>

            <div class="detail-info">
                <span class="badge-cat"><?= htmlspecialchars($produit['cat_nom']); ?></span>
                <h1><?= htmlspecialchars($produit['nom']); ?></h1>
                <p class="detail-price"><?= number_format($produit['prix'], 2, ',', ' '); ?> €</p>
                
                <div class="detail-description">
                    <h3>Description :</h3>
                    <p><?= nl2br(htmlspecialchars($produit['description'])); ?></p>
                </div>

                <?php if ($res_all->num_rows > 0): ?>
                <div class="detail-allergens">
                    <h3>Allergènes :</h3>
                    <ul>
                        <?php while($a = $res_all->fetch_assoc()): ?>
                            <li><?= htmlspecialchars($a['nom_allergene']); ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="detail-actions">
                    <a href="commande.php" class="btn-submit">Commander ce produit</a>
                    <a href="catalogue.php" class="btn-back">← Retour au catalogue</a>
                </div>
            </div>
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