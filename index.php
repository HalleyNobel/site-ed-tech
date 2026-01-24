<?php
// Connexion à la base de données
require_once 'admin/config.php'; 

try {
    // 1. Récupération des membres de l'équipe
    $stmt_team = $pdo->query("SELECT * FROM team_members ORDER BY id ASC");
    $team_list = $stmt_team->fetchAll();

    // 2. NOUVEAU : Récupération des annonces actives (Table announcements)
    // On récupère les plus récentes en premier
    $stmt_annonces = $pdo->query("SELECT * FROM announcements WHERE is_active = 1 ORDER BY created_at DESC");
    $annonces_list = $stmt_annonces->fetchAll();

} catch (PDOException $e) {
    $team_list = [];
    $annonces_list = []; // En cas d'erreur, liste vide
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ED_TECHNOLOGY | Excellence Technologique</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root { --main-red: #e74c3c; --dark-bg: #0a0a0a; --card-bg: #161616; }
        body { background: var(--dark-bg); color: white; font-family: 'Poppins', sans-serif; margin: 0; overflow-x: hidden; scroll-behavior: smooth; }

        /* --- NAVIGATION --- */
        .navbar {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; max-width: 1200px; background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px); border: 2px solid var(--main-red);
            border-radius: 50px; padding: 10px 30px; z-index: 1000; transition: 0.4s;
        }
        .nav-container { display: flex; justify-content: space-between; align-items: center; }
        .nav-links { display: flex; list-style: none; gap: 5px; margin: 0; }
        .nav-links a { color: white; text-decoration: none; font-size: 0.8rem; padding: 8px 12px; border-radius: 25px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { background: var(--main-red); color: white; }

        /* --- HERO --- */
        .hero-section {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=1920');
            background-size: cover; background-position: center;
            display: flex; align-items: center; justify-content: center; text-align: center;
        }
        .hero-content h2 { font-size: 3.5rem; font-weight: 700; margin-bottom: 20px; }
        .hero-content span { color: var(--main-red); }

        /* --- SECTION À PROPOS --- */
        .history-section { padding: 100px 0; background: var(--dark-bg); }
        .history-grid { display: flex; align-items: center; gap: 50px; max-width: 1200px; margin: 0 auto; padding: 0 20px; flex-wrap: wrap; }
        
        .single-photo-box {
            position: relative; width: 100%; max-width: 500px; border-radius: 20px;
            overflow: hidden; cursor: pointer; border: 3px solid #333; transition: 0.4s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .single-photo-box:hover { border-color: var(--main-red); transform: scale(1.02); }
        .single-photo-box img { width: 100%; display: block; filter: brightness(0.6); transition: 0.5s; }
        .play-overlay { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 5rem; color: white; opacity: 0.8; }

        /* --- SECTION ANNONCES --- */
        .announcements-section { padding: 80px 0; background: #0f0f0f; }
        .horizontal-scroll {
            display: flex; overflow-x: auto; gap: 25px; padding: 40px 20px;
            scrollbar-width: none; -ms-overflow-style: none;
        }
        .horizontal-scroll::-webkit-scrollbar { display: none; }
        .annonce-card { min-width: 320px; background: var(--card-bg); border-radius: 20px; border: 1px solid #222; transition: 0.4s; cursor: pointer; }
        .annonce-card img { width: 100%; height: 220px; object-fit: cover; border-radius: 20px 20px 0 0; }
        .annonce-body { padding: 25px; }

        /* --- SECTION EQUIPE (DYNAMIQUE) --- */
        .team-section { padding: 100px 0; background: var(--dark-bg); text-align: center; }
        .team-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 30px; 
            max-width: 1200px; 
            margin: 50px auto 0; 
            padding: 0 20px; 
        }
        .team-card {
            background: var(--card-bg);
            padding: 30px 20px;
            border-radius: 20px;
            border: 1px solid #222;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }
        .team-card:hover {
            border-color: var(--main-red);
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(231, 76, 60, 0.1);
        }
        .team-img-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            border-radius: 15px;
            overflow: hidden;
            border: 2px solid #333;
            transition: 0.4s;
        }
        .team-card:hover .team-img-container { border-color: var(--main-red); }
        .team-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .team-info h4 { font-size: 1.3rem; margin-bottom: 5px; font-weight: 600; }
        .team-info p { color: var(--main-red); font-size: 0.9rem; font-weight: 400; letter-spacing: 1px; text-transform: uppercase; }

        /* --- FOOTER --- */
        footer {
            background: #080808;
            padding: 50px 0 30px;
            border-top: 1px solid #222;
            text-align: center;
        }
        .social-icons { margin-bottom: 20px; }
        .social-icons a {
            width: 45px; height: 45px; background: #1a1a1a; color: white;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%; margin: 0 10px; text-decoration: none; transition: 0.3s;
            font-size: 1.2rem;
        }
        .social-icons a:hover { background: var(--main-red); transform: translateY(-3px); color: white; }
        
        .copyright {
            margin-top: 30px;
            color: #666;
            font-size: 0.9rem;
            border-top: 1px solid #1a1a1a;
            padding-top: 20px;
        }

        .announcement-trigger {
            position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px;
            background: var(--main-red); color: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; cursor: pointer; z-index: 999;
            box-shadow: 0 5px 20px rgba(231, 76, 60, 0.4);
            transition: 0.3s; text-decoration: none;
            animation: pulse-red 2s infinite;
        }
        .announcement-trigger:hover { transform: scale(1.1); background: white; color: var(--main-red); }

        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(231, 76, 60, 0); }
            100% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
        }

        /* --- OVERLAYS --- */
        .full-overlay {
            position: fixed; top: 0; left: 100%; width: 100%; height: 100%;
            background: var(--dark-bg); z-index: 10000; transition: 0.6s cubic-bezier(0.77, 0, 0.175, 1);
            overflow-y: auto; display: flex; align-items: center; justify-content: center;
        }
        .full-overlay.active { left: 0; }
        
        .annonce-detail-container {
            display: flex; flex-direction: row; gap: 40px;
            width: 90%; max-width: 1100px; margin: auto; padding: 40px 0;
            align-items: center;
        }

        .detail-image-side { flex: 1; }
        .detail-image-side img { width: 100%; border-radius: 20px; border: 3px solid var(--main-red); box-shadow: 0 0 30px rgba(231, 76, 60, 0.3); }

        .detail-text-side { flex: 1.2; text-align: left; }
        .detail-text-side h1 { font-size: 2.5rem; color: var(--main-red); margin-bottom: 20px; line-height: 1.2; }
        .detail-text-side p { font-size: 1.1rem; line-height: 1.8; color: #ccc; margin-bottom: 30px; white-space: pre-wrap; }

        .close-overlay { 
            position: fixed; top: 30px; right: 40px; font-size: 1.2rem; 
            cursor: pointer; color: white; background: var(--main-red); 
            padding: 10px 25px; border-radius: 50px; z-index: 11000; font-weight: bold;
            display: none;
        }
        .full-overlay.active .close-overlay, 
        .lightbox.active .close-overlay { 
            display: block;
        }

        .lightbox { 
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.95); display: none; justify-content: center; align-items: center; z-index: 12000; 
        }
        .lightbox.active { display: flex; }
        .lightbox img { max-width: 85%; max-height: 80%; border: 3px solid var(--main-red); border-radius: 10px; }
        
        .whatsapp-btn {
            display: inline-flex; align-items: center; gap: 10px; background: #25d366; color: white;
            padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;
        }
        .whatsapp-btn:hover { background: #1da851; transform: translateY(-3px); color: white; }

        @media (max-width: 992px) {
            .annonce-detail-container { flex-direction: column; text-align: center; padding-top: 80px; }
            .detail-text-side { text-align: center; }
            .hero-content h2 { font-size: 2.2rem; }
            .announcement-trigger { bottom: 20px; right: 20px; }
        }
    </style>
</head>
<body>

    <a href="#annonces" class="announcement-trigger" title="Voir les annonces">
        <i class="bi bi-megaphone-fill"></i>
    </a>

    <nav class="navbar" id="mainNav">
        <div class="nav-container">
            <h1 style="margin:0; font-size: 1.6rem; font-weight: 700;">ED_<span style="color:var(--main-red)">TECH</span></h1>
            <ul class="nav-links">
                <li><a href="#hero" class="active">Accueil</a></li>
                <li><a href="#propos">À propos</a></li>
                <li><a href="#annonces">Annonces</a></li>
                <li><a href="#equipe">Équipe</a></li> 
                <li><a href="videos.php">Vidéos</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <header id="hero" class="hero-section">
        <div class="hero-content">
            <h2 class="fade-in">L'Avenir de la <span>Robotique</span> est ici.</h2>
            <p>Conception, Prototypage & Formations STEM de Haut Niveau.</p>
        </div>
    </header>

    <section id="propos" class="history-section">
        <div class="history-grid">
            <div style="flex: 1; min-width: 320px;">
                <h3 style="font-size: 2.8rem; color: var(--main-red); margin-bottom: 25px;">Notre Histoire</h3>
                <p style="line-height: 1.8; color: #ddd;">Fondée en 2022, ED_TECHNOLOGY transforme des idées en réalités robotiques.</p>
                <p style="font-style: italic; color: #888;">Cliquez sur l'image pour explorer notre galerie.</p>
            </div>
            <div style="flex: 1; display: flex; justify-content: center;">
                <div class="single-photo-box" onclick="openGallery(0)">
                    <img src="images/IMG_8619.png" alt="Galerie">
                    <div class="play-overlay"><i class="bi bi-play-circle-fill"></i></div>
                </div>
            </div>
        </div>
    </section>

    <section id="annonces" class="announcements-section">
        <div class="container">
            <h3 style="text-align: center; font-size: 2.8rem; margin-bottom: 40px;">Flash <span>Annonces</span></h3>
            <div class="horizontal-scroll">
                <?php if (!empty($annonces_list)): ?>
                    <?php foreach ($annonces_list as $index => $ann): ?>
                        <div class="annonce-card" onclick="showAnnonce(<?php echo $ann['id']; ?>)">
                            <img src="admin/uploads/annonces/<?php echo htmlspecialchars($ann['flyer_url'] ?: 'default_annonce.jpg'); ?>" alt="Annonce">
                            <div class="annonce-body">
                                <h4><?php echo htmlspecialchars($ann['title']); ?></h4>
                                <p><?php echo mb_strimwidth(htmlspecialchars($ann['message']), 0, 70, "..."); ?></p>
                                <span style="color: var(--main-red); font-weight: bold;">Détails <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; width: 100%; color: #666;">Aucune annonce publiée pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="equipe" class="team-section">
        <div class="container">
            <h3 style="font-size: 2.8rem;">Notre <span>Équipe</span></h3>
            <p style="color: #888;">Les experts derrière ED_TECHNOLOGY.</p>
            
            <div class="team-grid">
                <?php if (!empty($team_list)): ?>
                    <?php foreach ($team_list as $member): ?>
                        <div class="team-card">
                            <div class="team-img-container">
                                <img src="admin/uploads/team/<?php echo htmlspecialchars($member['photo_url']); ?>" alt="<?php echo htmlspecialchars($member['fullname']); ?>"> 
                            </div>
                            <div class="team-info">
                                <h4><?php echo htmlspecialchars($member['fullname']); ?></h4>
                                <p><?php echo htmlspecialchars($member['role']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #666; grid-column: 1 / -1;">Aucun membre d'équipe enregistré pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <h2 style="font-weight:700; margin-bottom: 10px;">ED_<span style="color:var(--main-red)">TECH</span></h2>
            <p style="color:#888; max-width: 600px; margin: 0 auto 25px;">Excellence technologique en robotique et électronique.</p>
            
            <div class="social-icons">
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="https://tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>

            <div class="copyright">
                <p>&copy; 2026 <strong>ED_TECHNOLOGY</strong>. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <div id="annonceOverlay" class="full-overlay">
        <span class="close-overlay" onclick="closeAnnonce()"><i class="bi bi-x-lg"></i> Fermer</span>
        <div class="annonce-detail-container">
            <div class="detail-image-side">
                <img id="overlay-img" src="" alt="Flyer Annonce">
            </div>
            <div class="detail-text-side">
                <h1 id="overlay-title"></h1>
                <p id="overlay-desc"></p>
                <a id="whatsapp-link" href="https://wa.me/237658164532" target="_blank" class="whatsapp-btn">
                    <i class="fab fa-whatsapp"></i> Rejoindre la discussion WhatsApp
                </a>
            </div>
        </div>
    </div>

    <div id="lightbox" class="lightbox">
        <span class="close-overlay" onclick="closeGallery()">&times; Fermer</span>
        <i class="bi bi-chevron-left nav-btn" style="position:absolute; left:20px; font-size:3rem; color:white; cursor:pointer;" onclick="changeImg(-1)"></i>
        <img id="lightbox-img" src="">
        <i class="bi bi-chevron-right nav-btn" style="position:absolute; right:20px; font-size:3rem; color:white; cursor:pointer;" onclick="changeImg(1)"></i>
    </div>

    <script>
        // Galerie
        const galleryPhotos = ["images/IMG_8619.png", "images/logo.png", "images/zootopia_ The selfie.png"];
        let currentImgIdx = 0;

        function openGallery(idx) {
            currentImgIdx = idx;
            document.getElementById('lightbox-img').src = galleryPhotos[currentImgIdx];
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeGallery() { 
            document.getElementById('lightbox').classList.remove('active'); 
            document.body.style.overflow = 'auto'; 
        }
        function changeImg(dir) {
            currentImgIdx = (currentImgIdx + dir + galleryPhotos.length) % galleryPhotos.length;
            document.getElementById('lightbox-img').src = galleryPhotos[currentImgIdx];
        }

        // JavaScript pour les annonces dynamiques
        // On transforme l'objet PHP en objet JSON pour le JavaScript
        const annoncesData = <?php echo json_encode($annonces_list); ?>;

        function showAnnonce(id) {
            // Trouver l'annonce correspondante dans les données
            const data = annoncesData.find(a => a.id == id);
            
            if(data) {
                document.getElementById('overlay-img').src = "admin/uploads/annonces/" + (data.flyer_url || 'default_annonce.jpg');
                document.getElementById('overlay-title').innerText = data.title;
                document.getElementById('overlay-desc').innerText = data.message;
                document.getElementById('annonceOverlay').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }
        
        function closeAnnonce() { 
            document.getElementById('annonceOverlay').classList.remove('active'); 
            document.body.style.overflow = 'auto'; 
        }

        // Navigation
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