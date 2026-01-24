<?php
session_start();
require_once 'config.php'; // Connexion à la base de données via PDO

$error = false;

// Vérification de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = $_POST['username'];
    $pass_input = $_POST['password'];

    // Préparation de la requête pour éviter les injections SQL
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$user_input]);
    $admin = $stmt->fetch();

    // Vérification de l'existence de l'utilisateur et du mot de passe haché
    if ($admin && password_verify($pass_input, $admin['password'])) {
        // Authentification réussie : on initialise les sessions
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['admin_photo'] = $admin['photo_url'];

        header("Location: dashboard.php");
        exit();
    } else {
        // Échec de connexion
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin | ED_TECHNOLOGY</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-red: #e74c3c;
            --dark-bg: #0a0a0a;
            --card-bg: #161616;
            --text-white: #ffffff;
            --text-gray: #888;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark-bg);
            background-image: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-white);
        }

        .login-container { width: 100%; max-width: 400px; padding: 20px; }

        .login-card {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #222;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: var(--primary-red);
        }

        .logo-area { margin-bottom: 30px; }
        .logo-area h2 { font-size: 1.8rem; font-weight: 700; }
        .logo-area h2 span { color: var(--primary-red); }
        .logo-area p { color: var(--text-gray); font-size: 0.9rem; margin-top: 5px; }

        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; font-size: 0.85rem; color: var(--text-gray); margin-bottom: 8px; margin-left: 5px; }

        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i { position: absolute; left: 15px; color: var(--text-gray); }

        .form-group input {
            width: 100%; padding: 12px 15px 12px 45px;
            background: #0f0f0f; border: 1px solid #333;
            border-radius: 10px; color: white; outline: none;
            transition: 0.3s; font-family: inherit;
        }

        .form-group input:focus { border-color: var(--primary-red); box-shadow: 0 0 10px rgba(231, 76, 60, 0.2); }

        .btn-login {
            width: 100%; padding: 14px; background: var(--primary-red);
            border: none; border-radius: 10px; color: white;
            font-weight: 600; font-size: 1rem; cursor: pointer;
            transition: 0.3s; margin-top: 10px;
        }

        .btn-login:hover { background: #c0392b; transform: translateY(-2px); }

        .back-site { margin-top: 25px; display: block; text-decoration: none; color: var(--text-gray); font-size: 0.85rem; transition: 0.3s; }
        .back-site:hover { color: var(--text-white); }

        .error-msg {
            background: rgba(231, 76, 60, 0.15);
            color: #ff4d4d;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            border: 1px solid rgba(231, 76, 60, 0.3);
            display: block; /* Affiché par PHP conditionnellement */
        }

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-area">
                <h2>ED_<span>TECH</span></h2>
                <p>Administration Privée</p>
            </div>

            <?php if ($error): ?>
                <div class="error-msg">Identifiants incorrects.</div>
            <?php endif; ?>

            <form action="connexion.php" method="POST">
                <div class="form-group">
                    <label>Nom d'utilisateur</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" placeholder="Votre identifiant" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">Se connecter</button>
            </form>

            <a href="../index.php" class="back-site">
                <i class="fas fa-arrow-left"></i> Retour au site public
            </a>
        </div>
    </div>

</body>
</html>