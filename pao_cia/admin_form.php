<?php
session_start();
require_once 'dbconfig.php';

// Sécurité Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// 1. INITIALISATION DES VARIABLES
$id_produit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mode_edition = ($id_produit > 0);
$nom = $description = $photo = "";
$prix = 0;
$id_cat = 0;
$accueil = 0;
$allergenes_produit = [];

// 2. SI MODE ÉDITION : RÉCUPÉRER LES INFOS ACTUELLES
if ($mode_edition) {
    $stmt = $conn->prepare("SELECT * FROM PRODUIT WHERE id_produit = ?");
    $stmt->bind_param("i", $id_produit);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($p = $res->fetch_assoc()) {
        $nom = $p['nom'];
        $description = $p['description'];
        $prix = $p['prix'];
        $photo = $p['photo'];
        $id_cat = $p['id_categorie'];
        $accueil = $p['selection_accueil'];
    }
    // Récupérer les allergènes déjà cochés
    $res_a = $conn->query("SELECT id_a FROM PRODUIT_ALLERGENES WHERE id_p = $id_produit");
    while($row = $res_a->fetch_assoc()) { $allergenes_produit[] = $row['id_a']; }
}

// 3. TRAITEMENT DU FORMULAIRE (SUBMIT)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $id_cat = $_POST['id_categorie'];
    $accueil = isset($_POST['selection_accueil']) ? 1 : 0;

    // Gestion de la photo
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "photos/" . $photo);
    }

    if ($mode_edition) {
        // UPDATE
        $stmt = $conn->prepare("UPDATE PRODUIT SET nom=?, description=?, prix=?, photo=?, id_categorie=?, selection_accueil=? WHERE id_produit=?");
        $stmt->bind_param("ssdsiii", $nom, $description, $prix, $photo, $id_cat, $accueil, $id_produit);
    } else {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO PRODUIT (nom, description, prix, photo, id_categorie, selection_accueil) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsii", $nom, $description, $prix, $photo, $id_cat, $accueil);
    }

    if ($stmt->execute()) {
        $current_id = $mode_edition ? $id_produit : $conn->insert_id;
        
        // Mise à jour des allergènes (on vide et on remplit)
        $conn->query("DELETE FROM PRODUIT_ALLERGENES WHERE id_p = $current_id");
        if (!empty($_POST['allergenes'])) {
            $stmtA = $conn->prepare("INSERT INTO PRODUIT_ALLERGENES (id_p, id_a) VALUES (?, ?)");
            foreach ($_POST['allergenes'] as $id_a) {
                $stmtA->bind_param("ii", $current_id, $id_a);
                $stmtA->execute();
            }
        }
        header("Location: admin_page.php?success=1");
        exit();
    }
}

// Listes pour le formulaire
$categories = $conn->query("SELECT * FROM CATEGORIE");
$tous_allergenes = $conn->query("SELECT * FROM ALLERGENE");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $mode_edition ? "Modifier" : "Ajouter" ?> un produit</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <li><a href="admin.php">🛠️ Dashboard Admin</a></li>
            <li><a href="admin_page.php" class="active">📦 Gestion Catalogue</a></li>
            <li><a href="admin_commande.php">📑 Gestion Commandes</a></li>
            <button class="btn-logout" onclick="window.location.href='deconnexion.php'">Déconnexion</button>
        </ul>
    </nav>

    <a href="admin_page.php">Retour au Dashboard</a>
    <h1><?= $mode_edition ? "Modifier le produit : " . htmlspecialchars($nom) : "Ajouter un nouveau produit" ?></h1>

    <form method="POST" enctype="multipart/form-data">
        <p>
            Nom : <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
        </p>
        <p>
            Catégorie : 
            <select name="id_categorie">
                <?php while($c = $categories->fetch_assoc()): ?>
                    <option value="<?= $c['id_categorie'] ?>" <?= $id_cat == $c['id_categorie'] ? 'selected' : '' ?>>
                        <?= $c['nom'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>
            Prix : <input type="number" step="0.01" name="prix" value="<?= $prix ?>" required>
        </p>
        <p>
            Description :<br>
            <textarea name="description"><?= htmlspecialchars($description) ?></textarea>
        </p>
        <p>
            Photo : 
            <?php if($mode_edition): ?> (Laissez vide pour garder l'ancienne) <?php endif; ?>
            <input type="file" name="photo">
        </p>
        <p>
            <strong>Allergènes :</strong><br>
            <?php while($a = $tous_allergenes->fetch_assoc()): ?>
                <input type="checkbox" name="allergenes[]" value="<?= $a['id_allergene'] ?>" 
                <?= in_array($a['id_allergene'], $allergenes_produit) ? 'checked' : '' ?>> 
                <?= $a['nom_allergene'] ?><br>
            <?php endwhile; ?>
        </p>
        <p>
            <input type="checkbox" name="selection_accueil" <?= $accueil ? 'checked' : '' ?>> Mettre en avant sur l'accueil
        </p>
        <button type="submit"><?= $mode_edition ? "Sauvegarder les modifications" : "Créer le produit" ?></button>
    </form>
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