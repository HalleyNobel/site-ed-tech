<?php
// 1. Connexion à la base de données
require_once 'admin/config.php'; 

try {
    // Récupération de toutes les vidéos classées par date
    $stmt = $pdo->query("SELECT * FROM videos ORDER BY created_at DESC");
    $all_videos = $stmt->fetchAll();
} catch (PDOException $e) {
    $all_videos = [];
}

// Fonction pour extraire l'ID YouTube afin de créer le lien embed
function getYoutubeEmbed($url) {
    $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
    $longUrlRegex = '/youtube.com\/((?:embed|v|watch|shorts)\/|.*v=)([a-zA-Z0-9_-]+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) return "https://www.youtube.com/embed/" . $matches[2];
    if (preg_match($shortUrlRegex, $url, $matches)) return "https://www.youtube.com/embed/" . $matches[1];
    return $url;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vidéos | ED_TECHNOLOGY</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root { 
            --main-red: #e74c3c; 
            --dark-bg: #0a0a0a; 
        }

        body { 
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 40%, #4b0000 100%);
            background-attachment: fixed;
            color: white; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            overflow-x: hidden; 
        }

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

        .main-container {
            max-width: 1100px;
            margin: 140px auto 80px;
            padding: 0 20px;
        }

        .section-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 40px; text-align: center; }
        .section-title span { color: var(--main-red); }

        .video-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(5px);
        }
        .video-table td {
            vertical-align: top;
            padding: 30px;
            border: none;
        }
        .video-container { width: 500px; }
        .video-container iframe, .video-container div.placeholder-vid {
            width: 100%;
            height: 280px;
            border-radius: 10px;
            border: 1px solid var(--main-red);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }
        .video-description h3 {
            color: var(--main-red);
            margin-bottom: 15px;
            font-size: 1.4rem;
        }
        .video-description p {
            color: #ccc;
            line-height: 1.6;
        }
        .category-title {
            border-left: 5px solid var(--main-red);
            padding-left: 15px;
            margin: 60px 0 25px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }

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
            margin-top: 30px; color: #666; font-size: 0.9rem;
            border-top: 1px solid #1a1a1a; padding-top: 20px;
        }

        @media (max-width: 992px) {
            .video-table tr { display: flex; flex-direction: column; }
            .video-container { width: 100%; }
            .video-description { padding-top: 15px !important; }
        }
    </style>
</head>
<body>

    <nav class="navbar" id="mainNav">
        <div class="nav-container">
            <h1 style="margin:0; font-size: 1.6rem; font-weight: 700;">ED_<span style="color:var(--main-red)">TECH</span></h1>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="index.php#propos">À propos</a></li>
                <li><a href="index.php#annonces">Annonces</a></li>
                <li><a href="index.php#equipe">Équipe</a></li>
                <li><a href="videos.php" class="active">Vidéo</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-container">
        <h2 class="section-title">Galerie <span>Multimédia</span></h2>

        <?php
        $platforms = [
            'youtube' => ['label' => 'YouTube Projets', 'icon' => 'fa-youtube'],
            'tiktok' => ['label' => 'TikTok Shorts', 'icon' => 'fa-tiktok'],
            'facebook' => ['label' => 'Facebook Live', 'icon' => 'fa-facebook']
        ];

        foreach ($platforms as $key => $info):
            // Filtrer les vidéos par plateforme
            $filtered_videos = array_filter($all_videos, function($v) use ($key) {
                return $v['platform'] === $key;
            });

            if (!empty($filtered_videos)):
        ?>
            <h3 class="category-title"><i class="fab <?php echo $info['icon']; ?>"></i> <?php echo $info['label']; ?></h3>
            
            <?php foreach ($filtered_videos as $video): ?>
                <table class="video-table">
                    <tr>
                        <td class="video-container">
                            <?php if ($key === 'youtube'): ?>
                                <iframe src="<?php echo getYoutubeEmbed($video['video_url']); ?>" frameborder="0" allowfullscreen></iframe>
                            <?php elseif ($key === 'facebook'): ?>
                                <iframe src="https://www.facebook.com/plugins/video.php?href=<?php echo urlencode($video['video_url']); ?>&show_text=0" 
                                        width="100%" height="280" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true"></iframe>
                            <?php else: // TikTok ?>
                                <div class="placeholder-vid" style="background: #222; display: flex; flex-direction:column; align-items: center; justify-content: center; text-align:center; padding: 20px;">
                                    <i class="fab fa-tiktok" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <a href="<?php echo $video['video_url']; ?>" target="_blank" style="color:white; text-decoration:none; font-weight:600;">Regarder sur TikTok <i class="bi bi-box-arrow-up-right"></i></a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="video-description">
                            <h3>Vidéo de la plateforme <?php echo ucfirst($key); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($video['description'])); ?></p>
                        </td>
                    </tr>
                </table>
            <?php endforeach; ?>

        <?php 
            endif;
        endforeach; 

        if (empty($all_videos)): ?>
            <p style="text-align:center; color:#888; margin-top:50px;">Aucune vidéo n'a été publiée pour le moment.</p>
        <?php endif; ?>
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