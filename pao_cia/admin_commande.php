<?php
session_start();
require_once 'dbconfig.php';

// 1. SÉCURITÉ : Vérification du rôle administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// 2. LOGIQUE DE MISE À JOUR DU STATUT
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id_c = (int)$_POST['id_commande'];
    $nouveau_statut = $_POST['statut'];
    
    $stmt = $conn->prepare("UPDATE COMMANDE SET statut = ? WHERE id_commande = ?");
    $stmt->bind_param("si", $nouveau_statut, $id_c);
    
    if ($stmt->execute()) {
        header("Location: admin_commande.php?msg=updated");
        exit();
    }
}

// 3. RÉCUPÉRATION DES COMMANDES
// On récupère les commandes et les infos de l'utilisateur associé
$sql = "SELECT C.*, U.nom, U.prenom, U.email 
        FROM COMMANDE C 
        JOIN UTILISATEUR U ON C.id_utilisateur = U.id_utilisateur 
        ORDER BY C.id_commande DESC";
$res_commandes = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Commandes - Admin</title>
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


    <main class="container">
        <header style="margin-top: 40px;">
            <h1>Gestion des Commandes Clients</h1>
            <p>Consultez et mettez à jour l'état des livraisons en temps réel.</p>
        </header>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
            <div class="alert alert-success">Le statut de la commande a été mis à jour avec succès !</div>
        <?php endif; ?>

        <div class="admin-orders-list">
            <?php if ($res_commandes->num_rows > 0): ?>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Détails des produits</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($c = $res_commandes->fetch_assoc()): 
                            $id_cmd = $c['id_commande'];
                            
                            // Pour chaque commande, on récupère les lignes de produits associées
                            $sql_details = "SELECT LC.*, P.nom 
                                            FROM LIGNE_COMMANDE LC 
                                            JOIN PRODUIT P ON LC.id_produit = P.id_produit 
                                            WHERE LC.id_commande = $id_cmd";
                            $res_details = $conn->query($sql_details);
                            $total_commande = 0;
                        ?>
                        <tr>
                            <td><strong>#<?= $id_cmd ?></strong></td>
                            <td>
                                <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?><br>
                                <small style="color: #666;"><?= htmlspecialchars($c['email']) ?></small>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                            <td style="text-align: left; font-size: 0.85rem;">
                                <ul style="margin: 0; padding-left: 15px;">
                                    <?php while($d = $res_details->fetch_assoc()): 
                                        $st = $d['prix_unitaire'] * $d['quantite'];
                                        $total_commande += $st;
                                    ?>
                                        <li><?= $d['quantite'] ?>x <?= htmlspecialchars($d['nom']) ?> (<?= number_format($st, 2) ?> €)</li>
                                    <?php endwhile; ?>
                                </ul>
                                <hr style="border: 0; border-top: 1px solid #ddd; margin: 5px 0;">
                                <strong>Total : <?= number_format($total_commande, 2) ?> €</strong>
                            </td>
                            <td>
                                <span class="status-badge status-<?= strtolower(str_replace(' ', '', $c['statut'])) ?>">
                                    <?= $c['statut'] ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="admin_commande.php" style="display: flex; flex-direction: column; gap: 5px;">
                                    <input type="hidden" name="id_commande" value="<?= $id_cmd ?>">
                                    <select name="statut" style="padding: 5px; font-size: 0.8rem;">
                                        <option value="En attente" <?= $c['statut'] == 'En attente' ? 'selected' : '' ?>>En attente</option>
                                        <option value="Prête" <?= $c['statut'] == 'Prête' ? 'selected' : '' ?>>Prête à livrer</option>
                                        <option value="Livrée" <?= $c['statut'] == 'Livrée' ? 'selected' : '' ?>>Livrée</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-edit" style="padding: 5px; font-size: 0.75rem;">Mettre à jour</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-content">
                    <p>Aucune commande n'a encore été passée sur le site.</p>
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
</body>
</html>