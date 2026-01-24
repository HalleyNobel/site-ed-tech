<?php
session_start();
require_once 'config.php'; // Connexion PDO ($pdo)

// Sécurité : Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Récupération et nettoyage des données (NOMS SYNCHRONISÉS AVEC LE FORMULAIRE)
    $title = htmlspecialchars($_POST['service_title']);
    $description = htmlspecialchars($_POST['service_description']);
    
    // 2. Configuration du dossier d'upload
    $upload_dir = "uploads/services/";

    // Création du dossier si inexistant
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // 3. Traitement du fichier image (NOM SYNCHRONISÉ : service_image)
    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] === 0) {
        $image_name = $_FILES['service_image']['name'];
        $image_tmp = $_FILES['service_image']['tmp_name'];

        // Sécurisation de l'extension
        $file_extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($file_extension, $allowed_extensions)) {
            // Génération d'un nom unique
            $new_file_name = "service_" . time() . "_" . uniqid() . "." . $file_extension;
            $target_file = $upload_dir . $new_file_name;

            // 4. Déplacement du fichier vers le dossier final
            if (move_uploaded_file($image_tmp, $target_file)) {
                try {
                    // 5. Insertion en Base de Données
                    // Note : On garde 'title' et 'description' comme noms de colonnes SQL
                    $stmt = $pdo->prepare("INSERT INTO services (title, description, image_url) VALUES (?, ?, ?)");
                    $stmt->execute([$title, $description, $new_file_name]);
                    
                    header("Location: dashboard.php?msg=service_added");
                    exit();
                } catch (PDOException $e) {
                    // Nettoyage si la BD échoue
                    if(file_exists($target_file)) unlink($target_file);
                    die("Erreur Base de données : " . $e->getMessage());
                }
            } else {
                die("Erreur : Impossible de déplacer le fichier. Vérifiez les permissions du dossier " . $upload_dir);
            }
        } else {
            die("Erreur : Format d'image non autorisé.");
        }
    } else {
        // Cette erreur arrivait car le PHP cherchait 'image' au lieu de 'service_image'
        die("Erreur : Aucune image reçue ou problème d'upload.");
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>