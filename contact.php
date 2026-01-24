<?php
require_once 'admin/config.php';

$message_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $content = htmlspecialchars($_POST['content']);

    if (!empty($name) && !empty($email) && !empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO messages (client_name, client_email, subject, content) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $content])) {
            $message_status = "success";
        } else {
            $message_status = "error";
        }
    } else {
        $message_status = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | ED_TECHNOLOGY</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root { 
            --main-red: #e74c3c; 
            --dark-bg: #0a0a0a; 
            --input-bg: rgba(255, 255, 255, 0.05);
        }

        body { 
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #2c3e50 100%);
            background-attachment: fixed;
            color: white; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            overflow-x: hidden; 
        }

        /* --- NAVIGATION --- */
        .navbar {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; max-width: 1200px; background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px); border: 2px solid var(--main-red);
            border-radius: 50px; padding: 10px 30px; z-index: 1000; transition: 0.4s;
        }
        .nav-container { display: flex; justify-content: space-between; align-items: center; }
        .nav-links { display: flex; list-style: none; gap: 5px; margin: 0; padding: 0; }
        .nav-links a { color: white; text-decoration: none; font-size: 0.8rem; padding: 8px 12px; border-radius: 25px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { background: var(--main-red); color: white; }

        /* --- ALERTES --- */
        .alert {
            padding: 15px; border-radius: 10px; margin-bottom: 25px; text-align: center;
            animation: slideIn 0.5s ease;
        }
        .alert-success { background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71; }
        .alert-error { background: rgba(231, 76, 60, 0.2); border: 1px solid #e74c3c; color: #e74c3c; }
        @keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* --- SECTION CONTACT --- */
        .contact-section { max-width: 1100px; margin: 140px auto 80px; padding: 0 20px; }
        .contact-grid {
            display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px;
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px);
            border-radius: 30px; border: 1px solid rgba(231, 76, 60, 0.2);
            overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .contact-info { background: var(--main-red); padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        .contact-info h2 { font-size: 2rem; margin-bottom: 20px; }
        .info-item { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
        .info-item i { font-size: 1.5rem; }

        .contact-form { padding: 50px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: #bbb; }
        .form-control {
            width: 100%; padding: 12px 15px; background: var(--input-bg);
            border: 1px solid #333; border-radius: 10px; color: white; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--main-red); background: rgba(255,255,255,0.1); }
        textarea.form-control { height: 120px; resize: none; }

        .submit-btn {
            background: var(--main-red); color: white; border: none; padding: 15px 40px;
            border-radius: 50px; font-weight: 700; cursor: pointer; transition: 0.3s;
            width: 100%; text-transform: uppercase; letter-spacing: 1px;
        }
        .submit-btn:hover { background: white; color: var(--main-red); transform: translateY(-3px); }

        footer { background: #080808; padding: 50px 0 30px; border-top: 1px solid #222; text-align: center; }
        .social-icons a {
            width: 45px; height: 45px; background: #1a1a1a; color: white;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%; margin: 0 10px; text-decoration: none; transition: 0.3s;
        }
        .social-icons a:hover { background: var(--main-red); transform: translateY(-3px); color: white; }
        .copyright { margin-top: 30px; color: #666; font-size: 0.9rem; border-top: 1px solid #1a1a1a; padding-top: 20px; }

        @media (max-width: 992px) {
            .contact-grid { grid-template-columns: 1fr; }
            .navbar { width: 95%; }
        }
    </style>
</head>
<body>

    <nav class="navbar" id="mainNav">
        <div class="nav-container">
            <h1 style="margin:0; font-size: 1.6rem; font-weight: 700;">ED_<span style="color:var(--main-red)">TECH</span></h1>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="index.php#about">À propos</a></li>
                <li><a href="index.php#annonces">Annonces</a></li>
                <li><a href="index.php#team">Équipe</a></li>
                <li><a href="videos.php">Vidéo</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </div>
    </nav>

    <div class="contact-section">
        <h1 style="text-align: center; font-size: 3rem; margin-bottom: 50px;">Contactez <span>L'Expertise</span></h1>
        
        <?php if($message_status == "success"): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Votre message a été envoyé avec succès !</div>
        <?php elseif($message_status == "error"): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Erreur lors de l'envoi. Veuillez réessayer.</div>
        <?php endif; ?>

        <div class="contact-grid">
            <div class="contact-info">
                <h2>Parlons de vos projets</h2>
                <p style="margin-bottom: 40px; opacity: 0.9;">Notre équipe d'ingénieurs est prête à transformer vos idées technologiques en réalité.</p>
                
                <div class="info-item"><i class="bi bi-geo-alt-fill"></i><span>Yaoundé, Cameroun</span></div>
                <div class="info-item"><i class="bi bi-telephone-fill"></i><span>+237 6XX XX XX XX</span></div>
                <div class="info-item"><i class="bi bi-envelope-at-fill"></i><span>contact@edtechnology.cm</span></div>
                <div class="info-item"><i class="bi bi-clock-fill"></i><span>Lun - Ven : 08:00 - 18:00</span></div>
            </div>

            <div class="contact-form">
                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label>Nom Complet</label>
                        <input type="text" name="name" class="form-control" placeholder="Ex: Jean Dupont" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Sujet du message</label>
                        <input type="text" name="subject" class="form-control" placeholder="Ex: Demande de partenariat" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="content" class="form-control" placeholder="Décrivez votre besoin en détail..." required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Envoyer le message</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <h2 style="font-weight:700; margin-bottom: 10px;">ED_<span style="color:var(--main-red)">TECH</span></h2>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <div class="copyright">
                <p>&copy; 2026 <strong>ED_TECHNOLOGY</strong>. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        window.onscroll = () => {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 80) { 
                nav.style.top = "0"; nav.style.width = "100%"; nav.style.borderRadius = "0"; 
            } else { 
                nav.style.top = "20px"; nav.style.width = "90%"; nav.style.borderRadius = "50px"; 
            }
        };
    </script>
</body>
</html>