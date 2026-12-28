<?php
require_once 'dbconfig.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Récupération et nettoyage basique
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password_brut = $_POST['password'];

    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password_brut)) {
        
        // 2. Hachage du mot de passe (Sécurité imposée par le projet)
        $password_hash = password_hash($password_brut, PASSWORD_DEFAULT);

        // 3. Préparation de la requête (Protection contre injections SQL)
        $stmt = $conn->prepare("INSERT INTO UTILISATEUR (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'client')");
        $stmt->bind_param("ssss", $nom, $prenom, $email, $password_hash);

        if ($stmt->execute()) {
            // Redirection vers connexion avec un message de succès
            header("Location: connexion.php?inscription=success");
            exit();
        } else {
            echo "Erreur lors de l'inscription : " . $conn->error;
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
?>