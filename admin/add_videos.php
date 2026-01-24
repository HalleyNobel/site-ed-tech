<?php
session_start();
require_once 'config.php';

// Vérification sécurité
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $platform = $_POST['platform'];
    $video_url = htmlspecialchars($_POST['video_url']);
    $description = htmlspecialchars($_POST['description']);

    if (!empty($video_url)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO videos (platform, video_url, description) VALUES (?, ?, ?)");
            $stmt->execute([$platform, $video_url, $description]);
            
            // Redirection vers le dashboard sur l'onglet média
            header("Location: dashboard.php?msg=success");
            exit();
        } catch (PDOException $e) {
            die("Erreur lors de l'enregistrement : " . $e->getMessage());
        }
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>