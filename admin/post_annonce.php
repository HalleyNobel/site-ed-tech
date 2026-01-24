<?php
session_start();
require_once 'config.php';

// 1. PROTECTION : Vérifier si l'utilisateur est bien admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = htmlspecialchars($_POST['titre']);
    $message = htmlspecialchars($_POST['message']);
    $flyer_url = NULL; // Utiliser NULL par défaut pour la base de données

    // 2. GESTION DU TÉLÉCHARGEMENT DE L'IMAGE
    if (!empty($_FILES['flyer_img']['name'])) {
        $target_dir = "uploads/annonces/";
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = $_FILES['flyer_img']['name'];
        $file_tmp  = $_FILES['flyer_img']['tmp_name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Extensions autorisées
        $extensions = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($file_ext, $extensions)) {
            // Générer un nom unique pour éviter les doublons
            $new_file_name = "promo_" . time() . "_" . uniqid() . "." . $file_ext;
            $target_file = $target_dir . $new_file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                $flyer_url = $new_file_name;
            }
        } else {
            // Erreur de format
            header("Location: dashboard.php?status=invalid_format");
            exit();
        }
    }

    // 3. INSERTION DANS LA BASE (Notez le nom de la table : announcements)
    try {
        $stmt = $pdo->prepare("INSERT INTO announcements (title, message, flyer_url) VALUES (?, ?, ?)");
        if ($stmt->execute([$titre, $message, $flyer_url])) {
            header("Location: dashboard.php?status=annonce_ok");
        } else {
            header("Location: dashboard.php?status=error");
        }
    } catch (PDOException $e) {
        // En cas d'erreur SQL (ex: colonne mal nommée)
        header("Location: dashboard.php?status=db_error");
    }
    exit();
}