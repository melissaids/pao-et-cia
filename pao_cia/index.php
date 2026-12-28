<?php
session_start(); // Indispensable pour récupérer les infos de l'utilisateur connecté
require_once 'dbconfig.php';

// Requête pour les produits vedettes (affichage sur l'accueil)
$sql = "SELECT * FROM PRODUIT WHERE selection_accueil = 1 LIMIT 3";
$result = $conn->query($sql);

$produits_vedettes = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $produits_vedettes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pão & Cia - Accueil</title>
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

    <header class="histoire-hero">
        <div class="hero-content">
            <h1>L'Histoire de Pão & Cia : De la Seine au Tage.</h1> <br>
            <h3>Notre naissance :</h3> <br>
            <p>Tout a commencé par une amitié et un constat simple : le pain est le langage universel du partage. <br>
                Pão & Cia est née d'un rêve audacieux : celui de ne plus avoir à choisir entre le craquant d'une baguette parisienne et la douceur fondante d'un Pastel de Nata.</p> <br>
            <h3>Le Voyage des Saveurs</h3> <br>
            <p> "Pão" signifie Pain en portugais. "Cia" (Companhia) représente la Compagnie, le partage.<br> Notre boulangerie n'est pas qu'un commerce, c'est un pont jeté au-dessus de l'Atlantique. <br>
                Nous avons ramené dans nos valises le sel marin de l'Alentejo, les recettes de "Vovó" (grand-mère) et cette odeur de cannelle qui flotte dans les rues de Lisbonne, pour les marier au savoir-faire ancestral des boulangers français. </p> <br>
                <h3>Notre Mission</h3> <br>
            <p> Amener la culture portugaise au cœur des quartiers français et mélanger ces deux gastronomies pour créer un voyage incroyable. <br>
                Chaque matin, quand l'odeur du beurre chaud rencontre celle du chorizo grillé dans notre fournil, c'est cette histoire de fusion que nous vous racontons. </p>  <br>
        </div>
    </header>

    <main class="container">
        <section id="vedettes">
            <h2 class="section-title">Nos Créations Signature</h2>
            <div class="grille-produits">
                
                <?php if (empty($produits_vedettes)): ?>
                    <p>Découvrez bientôt nos produits mis en avant !</p>
                <?php else: ?>
                    <?php foreach ($produits_vedettes as $produit): ?>
                        <div class="card">
                            <div class="card-image">
                                <img src="photos/<?php echo htmlspecialchars($produit['photo']); ?>" 
                                     alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                            </div>
                            <div class="card-body">
                                <h3><?php echo htmlspecialchars($produit['nom']); ?></h3>
                                <p class="description"><?php echo htmlspecialchars($produit['description']); ?></p>
                                <div class="card-footer">
                                    <span class="prix"><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</span>
                                    <a href="produit_detail.php?id=<?php echo (int)$produit['id_produit']; ?>" class="btn-secondary">Détails</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </section>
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