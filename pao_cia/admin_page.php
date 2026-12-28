<?php
session_start();
require_once 'dbconfig.php';

// Sécurité Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Récupération des produits
$sql = "SELECT P.*, C.nom as cat_nom FROM PRODUIT P 
        JOIN CATEGORIE C ON P.id_categorie = C.id_categorie 
        ORDER BY C.nom, P.nom";
$produits = $conn->query($sql);

// Récupération des catégories pour le filtre
$categories = $conn->query("SELECT nom FROM CATEGORIE ORDER BY nom");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Pão & Cia</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-body">
    <nav class="navbar">
        <ul class="nav-links">
            <div class="logo-container">
                <img src="photos/logosansfond.png" alt="Logo Pão & Cia" class="logo-img">
                <h1 id="logo-title">Pão & Cia</h1>
            </div>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="catalogue.php">Catalogue</a></li>
            <li><a href="infos.php">Information Pratique</a></li>
            <li><a href="admin.php">🛠️ Dashboard Admin</a></li>
            <li><a href="admin_page.php" class="active">📦 Gestion Catalogue</a></li>
            <li><a href="admin_commande.php">📑 Gestion Commandes</a></li>
            <button class="btn-logout" onclick="window.location.href='deconnexion.php'">Déconnexion</button>
        </ul>
    </nav>

    <main class="container">
        <div class="admin-header">
            <h1>Gestion du Catalogue</h1>
            <div class="admin-controls">
                <div class="filter-group">
                    <input type="text" id="searchInput" placeholder="Rechercher un nom...">
                    <select id="categoryFilter">
                        <option value="all">Toutes les catégories</option>
                        <?php while($c = $categories->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($c['nom']) ?>"><?= htmlspecialchars($c['nom']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <a href="admin_form.php" class="btn-add">＋ Ajouter un Produit</a>
            </div>
        </div>

        <div class="admin-grid" id="adminGrid">
            <?php while($p = $produits->fetch_assoc()): ?>
                <div class="admin-card" 
                     data-name="<?= strtolower(htmlspecialchars($p['nom'])) ?>" 
                     data-cat="<?= htmlspecialchars($p['cat_nom']) ?>">
                    
                    <div class="admin-card-img">
                        <img src="photos/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                        <span class="badge-cat"><?= htmlspecialchars($p['cat_nom']) ?></span>
                    </div>
                    
                    <div class="admin-card-content">
                        <h3><?= htmlspecialchars($p['nom']) ?></h3>
                        <p class="admin-price"><?= number_format($p['prix'], 2, ',', ' ') ?> €</p>
                        
                        <div class="admin-card-actions">
                            <a href="admin_form.php?id=<?= $p['id_produit'] ?>" class="btn-edit">Modifier</a>
                            <button class="btn-delete btn-delete-js" 
                                    data-id="<?= $p['id_produit'] ?>" 
                                    data-nom="<?= htmlspecialchars($p['nom']) ?>">Supprimer</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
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