<?php
// 1. Connexion à la base de données
require_once 'admin/config.php'; 

try {
    // Récupération de tous les services
    $stmt = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
    $db_services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $db_services = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Services - ED_TECHNOLOGY</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --main-red: #e74c3c; --dark-bg: #0a0a0a; }
        body { background-color: var(--dark-bg); color: white; font-family: 'Poppins', sans-serif; margin: 0; overflow-x: hidden; }

        /* --- ANIMATION DE BULLES --- */
        #bg-canvas {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1; background: radial-gradient(circle at center, #111 0%, #000 100%);
        }

        /* --- NAVIGATION --- */
        .navbar {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; max-width: 1200px; background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px); border: 2px solid var(--main-red);
            border-radius: 50px; padding: 10px 30px; z-index: 1000; transition: 0.4s;
        }
        .nav-container { display: flex; justify-content: space-between; align-items: center; width: 100%; }
        .nav-links { display: flex; list-style: none; gap: 5px; margin: 0; padding: 0; }
        .nav-links a { color: white; text-decoration: none; font-size: 0.8rem; padding: 8px 12px; border-radius: 25px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { background: var(--main-red); color: white; }

        /* --- SERVICES CARDS --- */
        .service-item {
            cursor: pointer; transition: 0.3s; background: rgba(26, 26, 26, 0.8);
            padding: 30px; border-radius: 15px; border: 1px solid #333; height: 100%;
            backdrop-filter: blur(5px);
        }
        .service-item:hover { border-color: var(--main-red); transform: translateY(-10px); background: rgba(35, 35, 35, 0.9); }
        .service-item .icon { font-size: 40px; color: var(--main-red); margin-bottom: 20px; }
        .service-img-preview { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; border: 1px solid #333; }

        /* --- OVERLAY DETAILS --- */
        .full-page-overlay {
            position: fixed; top: 0; left: 100%; width: 100%; height: 100%;
            background: #0a0a0a; z-index: 9999; transition: 0.5s cubic-bezier(0.77, 0, 0.175, 1);
            overflow-y: auto; color: white;
        }
        .full-page-overlay.active { left: 0; }
        .btn-close-overlay {
            background: var(--main-red); color: white; border: none; padding: 10px 25px;
            border-radius: 50px; font-weight: 600; cursor: pointer;
        }

        /* --- FOOTER --- */
        footer {
            background: rgba(8, 8, 8, 0.9);
            padding: 50px 0 30px;
            border-top: 1px solid #222;
            text-align: center;
        }
        .social-icons a {
            width: 45px; height: 45px; background: #1a1a1a; color: white;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%; margin: 0 10px; text-decoration: none; transition: 0.3s;
            font-size: 1.2rem;
        }
        .social-icons a:hover { background: var(--main-red); transform: translateY(-3px); }
        .copyright { margin-top: 30px; color: #666; font-size: 0.9rem; border-top: 1px solid #1a1a1a; padding-top: 20px; }
        .feature-box { background: #1a1a1a; padding: 20px; border-radius: 8px; border-left: 4px solid var(--main-red); margin-bottom: 15px; }
    </style>
</head>

<body>

    <canvas id="bg-canvas"></canvas>

    <nav class="navbar" id="mainNav">
        <div class="nav-container">
            <h1 style="margin:0; font-size: 1.6rem; font-weight: 700; color: white;">ED_<span style="color:var(--main-red)">TECH</span></h1>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="index.php">À propos</a></li>
                <li><a href="index.php">Annonces</a></li>
                <li><a href="index.php">Équipe</a></li>
                <li><a href="videos.php">Vidéos</a></li>
                <li><a href="services.php" class="active">Service</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main style="padding-top: 120px;">
        <section style="padding: 60px 0;">
            <div class="container text-center mb-5">
                <h2 style="font-size: 3rem; font-weight: 700; text-shadow: 0 5px 15px rgba(0,0,0,0.5);">Nos Services <span style="color:var(--main-red)">Experts</span></h2>
                <p style="color: #bbb; font-size: 1.1rem;">L'innovation technologique au service de vos ambitions.</p>
            </div>

            <div class="container">
                <div class="row gy-4">
                    <?php if (empty($db_services)): ?>
                        <div class="col-12 text-center"><p>Aucun service disponible pour le moment.</p></div>
                    <?php else: ?>
                        <?php foreach($db_services as $service): ?>
                        <div class="col-lg-4 col-md-6" onclick="showDetails(<?php echo $service['id']; ?>)">
                            <div class="service-item text-center">
                                <img src="admin/uploads/services/<?php echo $service['image_url']; ?>" class="service-img-preview" alt="<?php echo htmlspecialchars($service['title']); ?>">
                                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                                <p><?php echo mb_strimwidth(htmlspecialchars($service['description']), 0, 100, "..."); ?></p>
                                <span style="color:var(--main-red); font-weight: bold;">Détails <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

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

    <div id="serviceDetailsOverlay" class="full-page-overlay">
        <div class="p-4 d-flex justify-content-between align-items-center bg-dark border-bottom border-secondary">
            <h2 id="overlay-title" class="m-0 text-danger"></h2>
            <button class="btn-close-overlay" onclick="closeDetails()"><i class="bi bi-x-lg"></i> Fermer</button>
        </div>
        <div class="container py-5" id="details-container"></div>
    </div>

    <script>
        // --- DONNÉES DYNAMIQUES DEPUIS PHP ---
        const servicesData = <?php echo json_encode($db_services); ?>;

        // --- ANIMATION DES BULLES (Background) ---
        const canvas = document.getElementById('bg-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        function initCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * canvas.width;
                this.y = canvas.height + Math.random() * 100;
                this.size = Math.random() * 3 + 1;
                this.speed = Math.random() * 1 + 0.5;
                this.opacity = Math.random() * 0.5 + 0.1;
            }
            update() { this.y -= this.speed; if (this.y < -10) this.reset(); }
            draw() {
                ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(231, 76, 60, ${this.opacity})`; ctx.fill();
            }
        }
        function createParticles() { particles = []; for (let i = 0; i < 80; i++) { particles.push(new Particle()); } }
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => { p.update(); p.draw(); });
            requestAnimationFrame(animate);
        }
        window.addEventListener('resize', initCanvas);
        initCanvas(); createParticles(); animate();

        // --- NAVIGATION SCROLL ---
        window.onscroll = () => {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) { 
                nav.style.top = "0"; nav.style.width = "100%"; nav.style.borderRadius = "0"; 
            } else { 
                nav.style.top = "20px"; nav.style.width = "90%"; nav.style.borderRadius = "50px"; 
            }
        };

        // --- GESTION DES DÉTAILS ---
        function showDetails(serviceId) {
            const data = servicesData.find(s => s.id == serviceId);
            if(!data) return;

            document.getElementById('overlay-title').innerText = data.title;
            document.getElementById('details-container').innerHTML = `
                <div class="row g-5">
                    <div class="col-lg-6">
                        <img src="admin/uploads/services/${data.image_url}" class="img-fluid rounded border border-danger shadow-lg">
                    </div>
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold">${data.title}</h1>
                        <p class="text-danger fw-bold">Expertise ED_TECHNOLOGY</p>
                        <div class="mt-4" style="font-size: 1.1rem; line-height: 1.8; color: #ccc;">
                            ${data.description.replace(/\n/g, '<br>')}
                        </div>
                        <div class="mt-5">
                            <a href="contact.php" class="btn btn-danger btn-lg px-5 rounded-pill">Demander un devis</a>
                        </div>
                    </div>
                </div>`;
            document.getElementById('serviceDetailsOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeDetails() {
            document.getElementById('serviceDetailsOverlay').classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>