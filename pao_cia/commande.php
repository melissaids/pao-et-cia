<?php
session_start();
require_once 'dbconfig.php';

// SÉCURITÉ : Redirection si non connecté
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$step = $_GET['step'] ?? 'boutique';

// --- LOGIQUE DU PANIER ---

// Ajouter un produit
if (isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['id_produit'];
    $qty = (int)$_POST['quantite'];
    if ($qty > 0) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    }
    header('Location: commande.php?step=boutique&added=1');
    exit;
}

// Supprimer un produit
if (isset($_POST['remove_item'])) {
    $id = (int)$_POST['id_produit'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: commande.php?step=panier');
    exit;
}

// Valider la commande
if (isset($_POST['confirm_order'])) {
    if (empty($_SESSION['cart'])) {
        die("Erreur : Votre panier est vide.");
    }

    $conn->autocommit(FALSE);
    try {
        $user_id = $_SESSION['user_id'];
        
        // Insertion de la commande (Statut par défaut : En attente) [cite: 21]
        $stmtCmd = $conn->prepare("INSERT INTO COMMANDE (id_utilisateur, statut) VALUES (?, 'En attente')");
        $stmtCmd->bind_param("i", $user_id);
        $stmtCmd->execute();
        $id_commande = $conn->insert_id;

        // Préparation de l'insertion des lignes
        $stmtLigne = $conn->prepare("INSERT INTO LIGNE_COMMANDE (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
        $stmtGetPrix = $conn->prepare("SELECT prix FROM PRODUIT WHERE id_produit = ?");

        foreach ($_SESSION['cart'] as $id_p => $qty) {
            $stmtGetPrix->bind_param("i", $id_p);
            $stmtGetPrix->execute();
            $res = $stmtGetPrix->get_result();
            $produit = $res->fetch_assoc();
            
            if ($produit) {
                $prix = $produit['prix'];
                $stmtLigne->bind_param("iiid", $id_commande, $id_p, $qty, $prix);
                $stmtLigne->execute();
            }
        }
        
        $conn->commit();
        unset($_SESSION['cart']); // On vide le panier après succès
        header('Location: commande.php?step=succes');
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        die("Erreur technique : " . $e->getMessage());
    }
    $conn->autocommit(TRUE);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commander - Pão & Cia</title>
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
        <h1>Espace Commande</h1>
    </header>

    <main class="container">
        
        <?php if ($step == 'boutique'): ?>
            <div>
                <h2>Nos Produits</h2>
                <a href="?step=panier" class="btn-secondary">
                    🛒 Mon Panier (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)
                </a>
            </div>

            <?php if (isset($_GET['added'])): ?>
                <p>✓ Produit ajouté au panier !</p>
            <?php endif; ?>

            <div class="grille-produits-commande">
    <?php
    // On récupère les produits
    $res = $conn->query("SELECT * FROM PRODUIT ORDER BY nom");
    while ($p = $res->fetch_assoc()): 
        $id_p = $p['id_produit'];
        
        // Requête pour les allergènes de ce produit spécifique
        $all_res = $conn->query("SELECT A.nom_allergene FROM ALLERGENE A 
                                JOIN PRODUIT_ALLERGENES PA ON A.id_allergene = PA.id_a 
                                WHERE PA.id_p = $id_p");
    ?>
        <div class="product-list-item">
            <img src="photos/<?= htmlspecialchars($p['photo']) ?>" class="product-order-img" alt="<?= htmlspecialchars($p['nom']) ?>">
            
            <div class="product-order-info">
                <strong><?= htmlspecialchars($p['nom']) ?></strong><br>
                <small><?= number_format($p['prix'], 2, ',', ' ') ?> €</small>
                
                <div class="order-allergen-list">
                    <?php while($all = $all_res->fetch_assoc()): ?>
                        <span class="order-badge-allergen"><?= htmlspecialchars($all['nom_allergene']) ?></span>
                    <?php endwhile; ?>
                </div>
            </div>

            <form action="commande.php" method="POST" class="order-form-action">
                <input type="hidden" name="id_produit" value="<?= $id_p ?>">
                <input type="number" name="quantite" value="1" min="1">
                <button type="submit" name="add_to_cart" class="btn-submit">Ajouter</button>
            </form>
        </div>
    <?php endwhile; ?>
</div>

        <?php elseif ($step == 'panier'): ?>
            <h2>Votre Récapitulatif</h2>
            <?php if (!empty($_SESSION['cart'])): ?>
                <table class="cart-table">
                    <thead>
                        <tr><th>Produit</th><th>Quantité</th><th>Prix Unitaire</th><th>Sous-total</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        $stmtItem = $conn->prepare("SELECT nom, prix FROM PRODUIT WHERE id_produit = ?");
                        foreach ($_SESSION['cart'] as $id => $qty): 
                            $stmtItem->bind_param("i", $id);
                            $stmtItem->execute();
                            $p = $stmtItem->get_result()->fetch_assoc();
                            if ($p):
                                $st = $p['prix'] * $qty;
                                $total += $st;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nom']) ?></td>
                            <td><?= $qty ?></td>
                            <td><?= number_format($p['prix'], 2) ?> €</td>
                            <td><?= number_format($st, 2) ?> €</td>
                            <td>
                                <form action="commande.php" method="POST">
                                    <input type="hidden" name="id_produit" value="<?= $id ?>">
                                    <button type="submit" name="remove_item">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>
                
                <div>
                    <h3>Total à payer à la livraison : <?= number_format($total, 2) ?> €</h3>
                    <p><em>Note : Le règlement se fera lors de la remise de votre commande.</em></p>
                    <a href="?step=boutique" class="btn-secondary"> ← Continuer mes achats</a>
                    <form action="commande.php" method="POST">
                        <button type="submit" name="confirm_order" class="btn-submit">VALIDER MA COMMANDE</button>
                    </form>
                </div>
            <?php else: ?>
                <p>Votre panier est vide. <a href="?step=boutique">Retourner à la boutique.</a></p>
            <?php endif; ?>

        <?php elseif ($step == 'succes'): ?>
            <div>
                <h2>Commande confirmée !</h2>
                <p>Merci pour votre confiance. Nos boulangers s'activent pour préparer vos produits.</p>
                <br>
                <a href="index.php" class="btn-submit" style="text-decoration: none;">Retour à l'accueil</a>
            </div>
        <?php endif; ?>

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