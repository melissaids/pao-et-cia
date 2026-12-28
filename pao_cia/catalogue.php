<?php
session_start();
require_once 'dbconfig.php';
$sql_cat = "SELECT * FROM CATEGORIE";
$res_cat = $conn->query($sql_cat);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue - Pão & Cia</title>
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
        <h1>Notre Catalogue Complet</h1>
        <p>Découvrez l'intégralité de nos créations artisanales et fait maison !</p>
    </header>

    <main class="container">
        <?php 
        if ($res_cat->num_rows > 0) {
            while($cat = $res_cat->fetch_assoc()) {
                echo "<section class='categorie-section'>";
                echo "<h2 class='cat-title'>" . htmlspecialchars($cat['nom']) . "</h2>";
                echo "<div class='grille-produits'>";

                // 2. Pour chaque catégorie, on va chercher ses produits
                $id_cat = $cat['id_categorie'];
                $sql_prod = "SELECT * FROM PRODUIT WHERE id_categorie = $id_cat";
                $res_prod = $conn->query($sql_prod);

                if ($res_prod->num_rows > 0) {
                    while($produit = $res_prod->fetch_assoc()) {
                        ?>
                        <div class="card">
                            <div class="card-image">
                                <img src="photos/<?php echo htmlspecialchars($produit['photo']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                            </div>
                            <div class="card-body">
                                <h3><?php echo htmlspecialchars($produit['nom']); ?></h3>
                                <p class="description"><?php echo htmlspecialchars($produit['description']); ?></p>
                                <div class="card-footer">
                                    <span class="prix"><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</span>
                                    <a href="produit_detail.php?id=<?php echo $produit['id_produit']; ?>" class="btn-secondary">Détails</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p>Aucun produit dans cette catégorie.</p>";
                }
                
                echo "</div>"; // Fermeture grille-produits
                echo "</section>";
            }
        }
        ?>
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