<?php
session_start();
require_once 'config.php';

// Protection : seul l'admin peut ajouter
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = htmlspecialchars($_POST['nom']);
    $role = htmlspecialchars($_POST['role']);
    
    // Dossier de destination (assure-toi que le dossier admin/uploads/team existe)
    $target_dir = "uploads/team/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $photo_url = "default_member.jpg"; // Image par défaut si vide

    if (!empty($_FILES['photo']['name'])) {
        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = "team_" . time() . "_" . uniqid() . "." . $file_ext;
            $target_file = $target_dir . $new_file_name;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $photo_url = $new_file_name;
            }
        }
    }

    // Insertion en BDD
    $stmt = $pdo->prepare("INSERT INTO team_members (fullname, role, photo_url) VALUES (?, ?, ?)");
    $stmt->execute([$fullname, $role, $photo_url]);

    // Redirection vers l'onglet équipe du dashboard
    header("Location: dashboard.php?section=team"); 
    exit();
}