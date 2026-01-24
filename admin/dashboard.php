<?php
session_start();
require_once 'config.php';

// 1. PROTECTION : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: connexion.php");
    exit();
}

// Initialisation des messages de retour
$message = "";

// --- LOGIQUE DE SUPPRESSION DES MESSAGES ---
if (isset($_GET['delete_id'])) {
    $id_to_delete = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    if ($stmt->execute([$id_to_delete])) {
        $message = "Message supprimé avec succès.";
    }
}

if (isset($_POST['delete_all_messages'])) {
    $pdo->query("DELETE FROM messages");
    $message = "Tous les messages ont été supprimés.";
}

// --- LOGIQUE DE SUPPRESSION DE MEMBRE (ÉQUIPE) ---
if (isset($_GET['delete_member_id'])) {
    $id_m = (int)$_GET['delete_member_id'];
    
    // Supprimer le fichier image physiquement
    $stmt_img = $pdo->prepare("SELECT photo_url FROM team_members WHERE id = ?");
    $stmt_img->execute([$id_m]);
    $m_img = $stmt_img->fetch();
    
    if ($m_img && !empty($m_img['photo_url'])) {
        $path = "uploads/team/" . $m_img['photo_url'];
        if (file_exists($path)) unlink($path);
    }

    $stmt = $pdo->prepare("DELETE FROM team_members WHERE id = ?");
    if ($stmt->execute([$id_m])) {
        $message = "Membre de l'équipe retiré avec succès.";
    }
}

// --- LOGIQUE POUR LES ANNONCES ---
if (isset($_GET['delete_annonce_id'])) {
    $id_ann = (int)$_GET['delete_annonce_id'];
    
    // Supprimer le flyer physiquement
    $stmt_fl = $pdo->prepare("SELECT flyer_url FROM announcements WHERE id = ?");
    $stmt_fl->execute([$id_ann]);
    $ann_fl = $stmt_fl->fetch();
    
    if ($ann_fl && !empty($ann_fl['flyer_url'])) {
        $path = "uploads/annonces/" . $ann_fl['flyer_url'];
        if (file_exists($path)) unlink($path);
    }

    $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
    if ($stmt->execute([$id_ann])) {
        $message = "Annonce supprimée avec succès.";
    }
}

// Toggle Statut Annonce (Active/Inactive)
if (isset($_GET['toggle_annonce_id'])) {
    $id_t = (int)$_GET['toggle_annonce_id'];
    $pdo->prepare("UPDATE announcements SET is_active = NOT is_active WHERE id = ?")->execute([$id_t]);
    $message = "Statut de l'annonce mis à jour.";
}

// --- RÉCUPÉRATION DES MESSAGES CLIENTS ---
$stmt_msg = $pdo->query("SELECT * FROM messages ORDER BY received_at DESC");
$all_messages = $stmt_msg->fetchAll();

// --- RÉCUPÉRATION DE L'ÉQUIPE ---
try {
    $stmt_team = $pdo->query("SELECT * FROM team_members ORDER BY id DESC");
    $all_team = $stmt_team->fetchAll();
} catch (PDOException $e) {
    $all_team = [];
}

// --- RÉCUPÉRATION DES ANNONCES ---
try {
    $stmt_ann = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
    $all_announcements = $stmt_ann->fetchAll();
} catch (PDOException $e) {
    $all_announcements = [];
}

// 2. LOGIQUE DE MISE À JOUR DU PROFIL
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $admin_id = $_SESSION['admin_id'];
    $new_username = htmlspecialchars($_POST['new_username']);
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
    $stmt->execute([$admin_id]);
    $admin = $stmt->fetch();

    if (password_verify($old_pass, $admin['password'])) {
        $photo_url = $admin['photo_url']; 
        if (!empty($_FILES['admin_photo']['name'])) {
            $target_dir = "uploads/admin/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            
            $file_ext = strtolower(pathinfo($_FILES['admin_photo']['name'], PATHINFO_EXTENSION));
            $new_file_name = "admin_" . time() . "." . $file_ext;
            $target_file = $target_dir . $new_file_name;

            if (move_uploaded_file($_FILES['admin_photo']['tmp_name'], $target_file)) {
                if ($admin['photo_url'] != 'admin_default.jpg' && file_exists($target_dir . $admin['photo_url'])) {
                    unlink($target_dir . $admin['photo_url']);
                }
                $photo_url = $new_file_name;
                $_SESSION['admin_photo'] = $photo_url;
            }
        }

        $final_pass = $admin['password'];
        if (!empty($new_pass)) {
            if ($new_pass === $confirm_pass) {
                $final_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            } else {
                $message = "Les nouveaux mots de passe ne correspondent pas.";
            }
        }

        if (empty($message)) {
            $update = $pdo->prepare("UPDATE admin_users SET username = ?, password = ?, photo_url = ? WHERE id = ?");
            if ($update->execute([$new_username, $final_pass, $photo_url, $admin_id])) {
                $_SESSION['username'] = $new_username;
                $message = "Profil mis à jour avec succès !";
            }
        }
    } else {
        $message = "Ancien mot de passe incorrect.";
    }
}

// --- RÉCUPÉRATION DES VIDÉOS ---
try {
    $stmt_vid = $pdo->query("SELECT * FROM videos ORDER BY created_at DESC");
    $all_videos = $stmt_vid->fetchAll();
} catch (PDOException $e) {
    $all_videos = [];
}

// --- LOGIQUE DE SUPPRESSION VIDÉO ---
if (isset($_GET['delete_video_id'])) {
    $id_v = (int)$_GET['delete_video_id'];
    $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
    if ($stmt->execute([$id_v])) {
        header("Location: dashboard.php?msg=deleted");
        exit();
    }
}

// --- RÉCUPÉRATION DES SERVICES ---
try {
    $stmt_serv = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
    $all_services = $stmt_serv->fetchAll();
} catch (PDOException $e) {
    $all_services = [];
}

// --- LOGIQUE DE SUPPRESSION SERVICE ---
if (isset($_GET['delete_service_id'])) {
    $id_s = (int)$_GET['delete_service_id'];
    
    // Optionnel : Supprimer le fichier image du dossier avant de supprimer l'entrée en BD
    $stmt_img = $pdo->prepare("SELECT image_url FROM services WHERE id = ?");
    $stmt_img->execute([$id_s]);
    $img_name = $stmt_img->fetchColumn();
    if($img_name && file_exists("uploads/services/" . $img_name)) {
        unlink("uploads/services/" . $img_name);
    }

    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    if ($stmt->execute([$id_s])) {
        header("Location: dashboard.php?msg=service_deleted");
        exit();
    }
}

// --- RÉCUPÉRATION DES STATISTIQUES (7 derniers jours) ---
try {
    // On récupère les 7 derniers jours
    $stmt_stats = $pdo->query("SELECT * FROM site_stats ORDER BY stat_date DESC LIMIT 7");
    $stats_data = array_reverse($stmt_stats->fetchAll()); // On inverse pour avoir l'ordre chronologique

    // Préparation des données pour le graphique JS
    $labels = [];
    $visits = [];
    $interactions = [];
    $total_visits = 0;

    foreach ($stats_data as $s) {
        $labels[] = date('d/m', strtotime($s['stat_date']));
        $visits[] = $s['visit_count'];
        $interactions[] = $s['interaction_count'];
        $total_visits += $s['visit_count'];
    }
} catch (PDOException $e) {
    $labels = $visits = $interactions = [];
    $total_visits = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | ED_TECHNOLOGY</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-red: #e74c3c;
            --dark-sidebar: #111;
            --dark-bg: #1a1a1a;
            --card-bg: #222;
            --text-white: #ffffff;
            --text-gray: #bbb;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: var(--dark-bg); color: var(--text-white); display: flex; }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px; height: 100vh; background: var(--dark-sidebar);
            position: fixed; display: flex; flex-direction: column; padding: 20px;
            border-right: 1px solid #333; z-index: 100;
        }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo h2 span { color: var(--primary-red); }
        .sidebar ul { list-style: none; margin-top: 20px; }
        .sidebar ul li { 
            padding: 15px; cursor: pointer; border-radius: 8px; 
            transition: 0.3s; margin-bottom: 5px; display: flex; align-items: center; gap: 10px;
        }
        .sidebar ul li:hover, .sidebar ul li.active { background: var(--primary-red); color: white; }
        .view-site { margin: 20px 0; }
        .btn-view-site { 
            display: block; text-align: center; padding: 10px; background: #333; 
            color: white; text-decoration: none; border-radius: 5px; font-size: 0.8em;
        }

        /* --- CONTENT AREA --- */
        .content { margin-left: 260px; width: calc(100% - 260px); padding: 30px; min-height: 100vh; }
        header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 40px; border-bottom: 1px solid #333; padding-bottom: 20px;
        }
        .user-header { display: flex; align-items: center; gap: 15px; }
        .profile-pic-small { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--primary-red); object-fit: cover; }

        /* --- MESSAGES SPECIFIC STYLES --- */
        .messages-container { display: grid; grid-template-columns: 320px 1fr; gap: 0; height: 600px; background: #111; border-radius: 12px; border: 1px solid #333; overflow: hidden; }
        .messages-list { border-right: 1px solid #333; overflow-y: auto; background: #181818; }
        
        .msg-list-header { 
            padding: 15px; background: #222; border-bottom: 1px solid #333; 
            display: flex; justify-content: space-between; align-items: center;
        }
        .btn-delete-all { background: transparent; border: 1px solid #555; color: #888; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 0.7rem; transition: 0.3s; }
        .btn-delete-all:hover { background: var(--primary-red); color: white; border-color: var(--primary-red); }

        .message-item { padding: 15px; border-bottom: 1px solid #222; cursor: pointer; transition: 0.3s; position: relative; display: flex; justify-content: space-between; align-items: flex-start; }
        .message-item:hover { background: #252525; }
        .message-item.unread { border-left: 4px solid var(--primary-red); background: rgba(231, 76, 60, 0.05); }
        .msg-info-wrapper { flex: 1; overflow: hidden; }
        .msg-meta { display: flex; justify-content: space-between; font-size: 0.75rem; margin-bottom: 5px; color: #888; }
        .msg-sender { font-weight: 600; color: #fff; display: block; }
        .msg-subject { font-size: 0.85rem; color: #bbb; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        
        .btn-delete-single { color: #444; padding: 5px; transition: 0.3s; }
        .btn-delete-single:hover { color: var(--primary-red); }

        .message-detail { padding: 30px; overflow-y: auto; background: #111; }
        #detail-placeholder { height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #444; }
        .detail-header { margin-bottom: 30px; }
        .detail-header h4 { font-size: 1.5rem; color: var(--primary-red); margin-bottom: 10px; }
        .detail-info { background: #1a1a1a; padding: 15px; border-radius: 8px; border: 1px solid #333; font-size: 0.9rem; }
        .detail-body { line-height: 1.8; color: #ddd; white-space: pre-wrap; font-size: 1rem; }

        /* --- CARDS & STATS --- */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .card { background: var(--card-bg); padding: 20px; border-radius: 12px; border-bottom: 4px solid var(--primary-red); }
        .card h3 { font-size: 1.8rem; margin-bottom: 5px; }

        .admin-section { animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .form-card { background: var(--card-bg); padding: 25px; border-radius: 15px; margin-bottom: 25px; }
        .form-card h3 { margin-bottom: 20px; color: var(--primary-red); display: flex; align-items: center; gap: 10px; }
        
        label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--text-gray); }
        form input, form select, form textarea {
            width: 100%; padding: 12px; margin-bottom: 15px; background: #111; 
            border: 1px solid #444; color: white; border-radius: 8px; outline: none;
        }

        .btn-red { 
            background: var(--primary-red); color: white; border: none; 
            padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.3s;
        }
        .btn-red:hover { background: white; color: var(--primary-red); }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; background: rgba(231, 76, 60, 0.2); border: 1px solid var(--primary-red); }

        .profile-setup { display: flex; flex-direction: column; align-items: center; margin-bottom: 20px; }
        .profile-img-large { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-red); margin-bottom: 15px; }

        .logout { margin-top: auto; padding-top: 20px; }
        .logout a { color: #888; text-decoration: none; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
        .logout a:hover { color: var(--primary-red); }

        /* --- TABLES --- */
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .admin-table th { text-align: left; padding: 12px; border-bottom: 2px solid #333; color: var(--primary-red); font-size: 0.9rem; }
        .admin-table td { padding: 12px; border-bottom: 1px solid #222; vertical-align: middle; }
        .team-img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid #444; }
        .annonce-img { width: 60px; height: 40px; border-radius: 4px; object-fit: cover; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; }
        .badge-active { background: #2ecc71; color: white; }
        .badge-inactive { background: #555; color: #ccc; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="logo">
            <h2>ED_<span>TECH</span></h2>
        </div>
        
        <div class="view-site">
            <a href="../index.php" target="_blank" class="btn-view-site">
                <i class="fas fa-external-link-alt"></i> Voir le site public
            </a>
        </div>

        <ul>
            <li class="active" onclick="showSection('stats', this)"><i class="fas fa-chart-line"></i> Statistiques</li>
            <li onclick="showSection('services-admin', this)"><i class="fas fa-concierge-bell"></i> Services</li>
            <li onclick="showSection('media', this)"><i class="fas fa-video"></i> Vidéos</li>
            <li id="menu-annonce" onclick="showSection('annonce', this)"><i class="fas fa-bullhorn"></i> Annonces</li>
            <li id="menu-team" onclick="showSection('team', this)"><i class="fas fa-users"></i> Équipe</li>
            <li id="menu-leads" onclick="showSection('leads', this)"><i class="fas fa-envelope"></i> Messages</li>
            <li onclick="showSection('profile', this)"><i class="fas fa-user-shield"></i> Mon Profil</li>
        </ul>

        <div class="logout">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </nav>

    <main class="content">
        <header>
            <h1 id="section-title">Tableau de Bord</h1>
            <div class="user-header">
                <span>Bienvenue, <strong><?php echo $_SESSION['username']; ?></strong></span>
                <img src="uploads/admin/<?php echo $_SESSION['admin_photo'] ?? 'admin_default.jpg'; ?>" alt="Profil" class="profile-pic-small" id="header-profile-pic">
            </div>
        </header>

        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <section id="stats" class="admin-section">
           <div class="cards">
    <div class="card">
        <h3><?php echo number_format($total_visits); ?></h3>
        <p>Visites (7j)</p>
    </div>
    
    <div class="card">
        <h3><?php echo count(array_filter($all_messages, function($m){ return !isset($m['is_read']) || !$m['is_read']; })); ?></h3>
        <p>Nouveaux Messages</p>
    </div>

    <div class="card">
        <h3>
            <?php 
            $total_inter = array_sum($interactions);
            echo ($total_visits > 0) ? round(($total_inter / $total_visits) * 100) : 0; 
            ?>%
        </h3>
        <p>Interaction</p>
    </div>
</div>
        </section>

        <section id="services-admin" class="admin-section" style="display:none;">
            <div class="form-card">
                <h3><i class="fas fa-plus-circle"></i> Ajouter un Service</h3>
               <form action="add_services.php" method="POST" enctype="multipart/form-data">
    <label>Image du service :</label>
    <input type="file" name="service_image" accept="image/*" required>
    
    <label>Titre :</label>
    <input type="text" name="service_title" placeholder="Ex: Maintenance" required>
    
    <label>Description :</label>
    <textarea name="service_description" rows="4" required></textarea>
    
    <button type="submit" class="btn-red">Publier le service</button>
</form>
            </div>
            <div class="form-card" style="margin-top: 30px;">
    <h3><i class="fas fa-concierge-bell"></i> Services Actuels</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Titre & Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($all_services)): ?>
                <tr><td colspan="3" style="text-align:center; color:#888; padding:20px;">Aucun service enregistré.</td></tr>
            <?php else: ?>
                <?php foreach($all_services as $service): ?>
                <tr>
                    <td>
                        <img src="uploads/services/<?php echo htmlspecialchars($service['image_url']); ?>" 
                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #444;">
                    </td>
                    <td>
                        <strong style="color: var(--primary-red);"><?php echo htmlspecialchars($service['title']); ?></strong>
                        <div style="font-size: 0.8rem; color: #bbb; margin-top: 5px;">
                            <?php echo mb_strimwidth(htmlspecialchars($service['description']), 0, 80, "..."); ?>
                        </div>
                    </td>
                    <td>
                        <a href="dashboard.php?delete_service_id=<?php echo $service['id']; ?>" 
                           style="color: #e74c3c; font-size: 1.1rem;" 
                           onclick="return confirm('Supprimer ce service définitivement ?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
        </section>

       <section id="media" class="admin-section" style="display:none;">
    <div class="form-card">
        <h3><i class="fas fa-video"></i> Ajouter une Vidéo</h3>
        <form action="add_videos.php" method="POST">
            <label>Plateforme :</label>
            <select name="platform">
                <option value="youtube">YouTube</option>
                <option value="tiktok">TikTok</option>
                <option value="facebook">Facebook</option>
            </select>
            <label>Lien de la vidéo :</label>
            <input type="text" name="video_url" placeholder="https://..." required>
            <label>Description :</label>
            <textarea name="description" placeholder="Description courte..." rows="3"></textarea>
            <button type="submit" class="btn-red">Ajouter à la galerie</button>
        </form>
    </div>

    <div class="form-card">
        <h3><i class="fas fa-list"></i> Liste des vidéos</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Plateforme</th>
                    <th>URL / Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($all_videos)): ?>
                    <tr><td colspan="3" style="text-align:center; color:#555; padding:20px;">Aucune vidéo enregistrée.</td></tr>
                <?php else: ?>
                    <?php foreach($all_videos as $vid): ?>
                    <tr>
                        <td>
                            <?php 
                                $icon = "fa-video";
                                if($vid['platform'] == 'youtube') $icon = "fa-youtube";
                                if($vid['platform'] == 'tiktok') $icon = "fa-tiktok";
                                if($vid['platform'] == 'facebook') $icon = "fa-facebook";
                            ?>
                            <i class="fab <?php echo $icon; ?>" style="color:var(--primary-red); font-size:1.2rem;"></i>
                            <span style="margin-left:8px; text-transform:capitalize;"><?php echo $vid['platform']; ?></span>
                        </td>
                        <td>
                            <div style="font-size:0.85rem; color:#fff; margin-bottom:4px;"><?php echo htmlspecialchars($vid['video_url']); ?></div>
                            <div style="font-size:0.75rem; color:#888;"><?php echo htmlspecialchars($vid['description']); ?></div>
                        </td>
                        <td>
                            <a href="dashboard.php?delete_video_id=<?php echo $vid['id']; ?>" 
                               style="color:#e74c3c;" 
                               onclick="return confirm('Supprimer cette vidéo ?');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section></section>

        <section id="annonce" class="admin-section" style="display:none;">
            <div class="form-card">
                <h3><i class="fas fa-bullhorn"></i> Créer une Annonce / Promo</h3>
                <form action="post_annonce.php" method="POST" enctype="multipart/form-data">
                    <label>Flyer ou Image illustrative :</label>
                    <input type="file" name="flyer_img" accept="image/*">
                    <input type="text" name="titre" placeholder="Titre de l'annonce" required>
                    <textarea name="message" placeholder="Détails de l'offre..." rows="4" required></textarea>
                    <button type="submit" class="btn-red">Diffuser l'annonce</button>
                </form>
            </div>

            <div class="form-card">
                <h3><i class="fas fa-list"></i> Annonces publiées</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Flyer</th>
                            <th>Titre</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_announcements)): ?>
                            <tr><td colspan="5" style="text-align:center; padding:20px; color:#555;">Aucune annonce en ligne.</td></tr>
                        <?php else: ?>
                            <?php foreach($all_announcements as $ann): ?>
                                <tr>
                                    <td>
                                        <?php if($ann['flyer_url']): ?>
                                            <img src="uploads/annonces/<?php echo $ann['flyer_url']; ?>" class="annonce-img">
                                        <?php else: ?>
                                            <span style="color:#444;">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($ann['title']); ?></strong></td>
                                    <td>
                                        <span class="badge <?php echo $ann['is_active'] ? 'badge-active' : 'badge-inactive'; ?>">
                                            <?php echo $ann['is_active'] ? 'Active' : 'Masquée'; ?>
                                        </span>
                                    </td>
                                    <td style="font-size: 0.8rem; color:#888;"><?php echo date('d/m/Y', strtotime($ann['created_at'])); ?></td>
                                    <td>
                                        <a href="dashboard.php?toggle_annonce_id=<?php echo $ann['id']; ?>" title="Masquer/Afficher" style="color:#888; margin-right:10px;">
                                            <i class="fas <?php echo $ann['is_active'] ? 'fa-eye-slash' : 'fa-eye'; ?>"></i>
                                        </a>
                                        <a href="dashboard.php?delete_annonce_id=<?php echo $ann['id']; ?>" 
                                           style="color:#e74c3c;" 
                                           onclick="return confirm('Supprimer cette annonce ?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="team" class="admin-section" style="display:none;">
            <div class="form-card">
                <h3><i class="fas fa-user-plus"></i> Nouveau Membre</h3>
                <form action="add_team.php" method="POST" enctype="multipart/form-data">
                    <label>Photo de profil :</label>
                    <input type="file" name="photo" required>
                    <input type="text" name="nom" placeholder="Nom Complet" required>
                    <input type="text" name="role" placeholder="Poste (ex: CEO, Développeur...)" required>
                    <button type="submit" class="btn-red">Ajouter le membre</button>
                </form>
            </div>

            <div class="form-card">
                <h3><i class="fas fa-users"></i> Membres Actuels</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Nom</th>
                            <th>Poste</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_team)): ?>
                            <tr><td colspan="4" style="text-align:center; color:#555; padding:20px;">Aucun membre enregistré.</td></tr>
                        <?php else: ?>
                            <?php foreach($all_team as $member): ?>
                            <tr>
                                <td><img src="uploads/team/<?php echo htmlspecialchars($member['photo_url']); ?>" class="team-img"></td>
                                <td style="font-weight:600;"><?php echo htmlspecialchars($member['fullname']); ?></td>
                                <td style="color:#888;"><?php echo htmlspecialchars($member['role']); ?></td>
                                <td>
                                    <a href="dashboard.php?delete_member_id=<?php echo $member['id']; ?>" 
                                       style="color:#555;" 
                                       onclick="return confirm('Supprimer ce membre ?');">
                                         <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="leads" class="admin-section" style="display:none;">
            <div class="messages-container">
                <div class="messages-list">
                    <div class="msg-list-header">
                        <span style="font-size: 0.8rem; font-weight: 600;">Inbox</span>
                        <?php if (!empty($all_messages)): ?>
                        <form method="POST" onsubmit="return confirm('Supprimer définitivement tous les messages ?');">
                            <button type="submit" name="delete_all_messages" class="btn-delete-all">Tout supprimer</button>
                        </form>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($all_messages)): ?>
                        <p style="padding:20px; color:#555; text-align:center;">Aucun message reçu.</p>
                    <?php else: ?>
                        <?php foreach($all_messages as $msg): ?>
                            <div class="message-item <?php echo (isset($msg['is_read']) && $msg['is_read']) ? '' : 'unread'; ?>" 
                                 onclick="openMessage(<?php echo htmlspecialchars(json_encode($msg)); ?>, this)">
                                <div class="msg-info-wrapper">
                                    <div class="msg-meta">
                                        <span class="msg-sender"><?php echo $msg['client_name']; ?></span>
                                        <span><?php echo date('d/m', strtotime($msg['received_at'])); ?></span>
                                    </div>
                                    <div class="msg-subject"><?php echo $msg['subject']; ?></div>
                                </div>
                                <a href="dashboard.php?delete_id=<?php echo $msg['id']; ?>" 
                                   class="btn-delete-single" 
                                   onclick="return confirm('Supprimer ce message ?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="message-detail">
                    <div id="detail-placeholder">
                        <i class="fas fa-envelope-open" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.1;"></i>
                        <p>Sélectionnez un message pour l'afficher</p>
                    </div>
                    <div id="detail-content" style="display:none;">
                        <div class="detail-header">
                            <h4 id="view-subject">Sujet du message</h4>
                            <div class="detail-info">
                                <p><strong>De :</strong> <span id="view-name"></span></p>
                                <p><strong>Email :</strong> <a href="" id="view-email" style="color:var(--primary-red); text-decoration:none;"></a></p>
                                <p><strong>Date :</strong> <span id="view-date"></span></p>
                            </div>
                        </div>
                        <div class="detail-body" id="view-text"></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="profile" class="admin-section" style="display:none;">
            <div class="form-card">
                <h3><i class="fas fa-user-cog"></i> Paramètres du Profil Admin</h3>
                <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="profile-setup">
                        <img src="uploads/admin/<?php echo $_SESSION['admin_photo'] ?? 'admin_default.jpg'; ?>" alt="Aperçu" class="profile-img-large" id="profile-preview">
                        <label>Changer la photo de profil :</label>
                        <input type="file" name="admin_photo" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <label>Nom d'utilisateur :</label>
                    <input type="text" name="new_username" value="<?php echo $_SESSION['username']; ?>" required>
                    <label>Ancien mot de passe (requis) :</label>
                    <input type="password" name="old_pass" placeholder="Mot de passe actuel" required>
                    <label>Nouveau mot de passe :</label>
                    <input type="password" name="new_pass" placeholder="Laisser vide si inchangé">
                    <label>Confirmer :</label>
                    <input type="password" name="confirm_pass" placeholder="Confirmer nouveau">
                    <button type="submit" class="btn-red">Sauvegarder mon profil</button>
                </form>
            </div>
        </section>

        <footer style="text-align: center; color: #555; font-size: 0.8em; margin-top: 50px;">
            &copy; 2026 ED_TECHNOLOGY - Administration Privée
        </footer>
    </main>

    <script>
        function showSection(sectionId, element) {
            document.querySelectorAll('.admin-section').forEach(s => s.style.display = 'none');
            document.getElementById(sectionId).style.display = (sectionId === 'leads') ? 'grid' : 'block';
            
            const titles = {
                'stats': 'Tableau de Bord',
                'services-admin': 'Gestion des Services',
                'media': 'Galerie Multimédia',
                'annonce': 'Annonces & Flyers',
                'team': 'Gestion d\'Équipe',
                'leads': 'Messages Clients',
                'profile': 'Mon Profil Admin'
            };
            document.getElementById('section-title').innerText = titles[sectionId];
            document.querySelectorAll('.sidebar ul li').forEach(li => li.classList.remove('active'));
            element.classList.add('active');
        }

        function openMessage(msg, element) {
            document.getElementById('detail-placeholder').style.display = 'none';
            document.getElementById('detail-content').style.display = 'block';

            document.getElementById('view-subject').innerText = msg.subject;
            document.getElementById('view-name').innerText = msg.client_name;
            document.getElementById('view-email').innerText = msg.client_email;
            document.getElementById('view-email').href = "mailto:" + msg.client_email;
            document.getElementById('view-date').innerText = msg.received_at;
            document.getElementById('view-text').innerText = msg.content;

            if(element.classList.contains('unread')) {
                element.classList.remove('unread');
                fetch('mark_as_read.php?id=' + msg.id);
            }
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) { document.getElementById('profile-preview').src = e.target.result; }
                reader.readAsDataURL(input.files[0]);
            }
        }

        const ctx = document.getElementById('interactionChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Vues du site',
                    data: [150, 220, 180, 310, 250, 400, 320],
                    borderColor: '#e74c3c',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(231, 76, 60, 0.1)'
                }]
            },
            options: { 
                responsive: true,
                plugins: { legend: { display: false } }, 
                scales: { 
                    y: { grid: { color: '#333' }, ticks: { color: '#888' } }, 
                    x: { grid: { color: '#333' }, ticks: { color: '#888' } } 
                } 
            }
        });
        
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('delete_id')) showSection('leads', document.getElementById('menu-leads'));
        if (urlParams.has('delete_member_id')) showSection('team', document.getElementById('menu-team'));
        // Redirection après action sur annonce
        if (urlParams.has('delete_annonce_id') || urlParams.has('toggle_annonce_id')) {
            showSection('annonce', document.getElementById('menu-annonce'));
        }
        if (urlParams.has('delete_video_id')) showSection('media', document.querySelector('li[onclick*="media"]'));
    </script>
</body>
</html>