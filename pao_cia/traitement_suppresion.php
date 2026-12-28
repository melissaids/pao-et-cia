<?php
session_start();
require_once 'dbconfig.php';

// Sécurité : réservé aux admins [cite: 15, 20]
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Utilisation d'une requête préparée pour la sécurité 
    $stmt = $conn->prepare("DELETE FROM PRODUIT WHERE id_produit = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: admin_page.php?msg=deleted");
    } else {
        header("Location: admin_page.php?msg=error");
    }
}
exit();
?>