<?php
// Configuration de la base de données
$host = 'localhost';         // En local, c'est généralement localhost
$db_name = 'ed_technology_db'; // Le nom de la base de données que nous avons créé
$username = 'root';          // Par défaut sur XAMPP/WAMP
$password = 'root';              // Par défaut vide sur XAMPP, 'root' sur MAMP (Mac)

try {
    // Création de la connexion via PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    // Configuration pour afficher les erreurs SQL si elles surviennent
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Mode de récupération par défaut (Tableau associatif)
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Si la connexion échoue, on affiche l'erreur
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>