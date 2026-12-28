<?php
session_start();
require_once 'dbconfig.php';

// Sécurité Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Récupération de quelques stats pour le tableau de bord
$nb_produits = $conn->query("SELECT COUNT(*) as total FROM PRODUIT")->fetch_assoc()['total'];
$nb_commandes_attente = $conn->query("SELECT COUNT(*) as total FROM COMMANDE WHERE statut = 'En attente'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - Pão & Cia</title>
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
            <li><a href="admin.php" class="active">🏠 Dashboard</a></li>
            <li><a href="admin_page.php">📦 Produits</a></li>
            <li><a href="admin_commande.php">📑 Commandes</a></li>
            <button class="btn-logout" onclick="window.location.href='deconnexion.php'">Déconnexion</button>
        </ul>
    </nav>

    <main class="container">
        <header style="margin-top: 40px;">
            <h1>Espace Administrateur</h1>
            <p>Bienvenue, <?= htmlspecialchars($_SESSION['prenom']) ?>. Que souhaitez-vous gérer aujourd'hui ?</p>
        </header>

        <div class="dashboard-grid">
            <div class="dashboard-item">
                <div class="dash-icon">📦</div>
                <h2>Gestion Catalogue</h2>
                <p>Vous avez actuellement <strong><?= $nb_produits ?></strong> produits en ligne.</p>
                <a href="admin_page.php" class="btn-add">Gérer les produits</a>
            </div>

            <div class="dashboard-item">
                <div class="dash-icon">📑</div>
                <h2>Gestion Commandes</h2>
                <p>Il y a <strong><?= $nb_commandes_attente ?></strong> commande(s) en attente de préparation.</p>
                <a href="admin_commande.php" class="btn-add" style="background-color: var(--couleur-principale) !important;">Voir les commandes</a>
            </div>
        </div>
    </main>
</body>
</html>