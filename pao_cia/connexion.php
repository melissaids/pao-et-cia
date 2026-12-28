<?php
session_start();
require_once 'dbconfig.php';

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // Requête préparée pour protéger contre les injections SQL [cite: 44]
        $stmt = $conn->prepare("SELECT id_utilisateur, nom, prenom, mot_de_passe, role FROM UTILISATEUR WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultat = $stmt->get_result();

        if ($user = $resultat->fetch_assoc()) {
            $auth_ok = false;

            // 1. On teste si c'est un hash (nouveaux utilisateurs sécurisés) [cite: 14]
            if (password_verify($password, $user['mot_de_passe'])) {
                $auth_ok = true;
            } 
            // 2. Sinon on teste en clair (pour tes comptes du dump SQL d'origine)
            elseif ($password === $user['mot_de_passe']) {
                $auth_ok = true;
            }

            if ($auth_ok) {
                // Initialisation de la session [cite: 15]
                $_SESSION['user_id'] = $user['id_utilisateur'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['role'] = $user['role'];

                header("Location: index.php");
                exit();
            } else {
                $erreur = "Mot de passe incorrect.";
            }
        } else {
            $erreur = "Aucun compte trouvé avec cet email.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Pão & Cia</title>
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
        <header class="connexion-header">
            <h1>Connexion</h1>
        </header>

        <?php if($erreur): ?>
            <p><?= $erreur ?></p>
        <?php endif; ?>

        <?php if(isset($_GET['inscription']) && $_GET['inscription'] == 'success'): ?>
            <p>Inscription réussie ! Connectez-vous.</p>
        <?php endif; ?>

        <form action="connexion.php" method="POST" class="connexion-form">
            <label>Email :</label>
            <input type="email" name="email" required>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
            <button type="submit" class="btn-submit">Se connecter</button>
        </form>
        
        <p>
            Pas encore de compte ? <a href="inscription.php">Inscrivez-vous ici</a>.
        </p>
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