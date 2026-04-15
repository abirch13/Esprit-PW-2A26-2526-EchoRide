<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Ride - Mon Espace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins','Segoe UI',sans-serif; background:linear-gradient(135deg,#0A2F44 0%,#0D1F3A 100%); min-height:100vh; color:#fff; }
        .navbar { background:rgba(10,47,68,0.95); backdrop-filter:blur(12px); padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(0,180,216,0.3); position:sticky; top:0; z-index:100; }
        .logo { display:flex; align-items:center; gap:12px; }
        .logo i { font-size:32px; color:#00B4D8; }
        .logo h1 { font-size:1.8rem; background:linear-gradient(135deg,#00B4D8,#48CAE4); -webkit-background-clip:text; background-clip:text; color:transparent; }
        .nav-right { display:flex; align-items:center; gap:1rem; }
        .user-badge { background:rgba(0,180,216,0.2); padding:0.5rem 1rem; border-radius:20px; border:1px solid rgba(0,180,216,0.3); font-size:0.9rem; }
        .btn-link { background:rgba(255,68,68,0.2); color:#ff6b6b; padding:0.5rem 1rem; border-radius:20px; text-decoration:none; transition:all 0.3s; border:1px solid rgba(255,68,68,0.3); font-size:0.9rem; }
        .btn-link:hover { background:rgba(255,68,68,0.35); }
        .dashboard-container { max-width:1100px; margin:3rem auto; padding:0 2rem; }
        .welcome-section { text-align:center; margin-bottom:3rem; }
        .welcome-section h2 { font-size:2.2rem; margin-bottom:0.5rem; }
        .welcome-section p { color:#90CAF9; font-size:1.1rem; }
        .highlight { color:#00B4D8; }
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.5rem; margin-bottom:3rem; }
        .stat-card { background:rgba(13,31,45,0.9); border-radius:20px; padding:1.5rem; border:1px solid rgba(0,180,216,0.2); text-align:center; transition:all 0.3s; }
        .stat-card:hover { border-color:#00B4D8; transform:translateY(-3px); box-shadow:0 8px 25px rgba(0,180,216,0.15); }
        .stat-card i { font-size:2.5rem; color:#00B4D8; margin-bottom:1rem; display:block; }
        .stat-card h3 { font-size:2rem; margin-bottom:0.3rem; }
        .stat-card p { color:#6B6B6B; font-size:0.9rem; }
        .actions-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:1.5rem; }
        .action-card { background:rgba(13,31,45,0.9); border-radius:20px; padding:2rem; border:1px solid rgba(0,180,216,0.2); transition:all 0.3s; text-decoration:none; color:white; display:block; }
        .action-card:hover { border-color:#00B4D8; transform:translateY(-3px); box-shadow:0 8px 25px rgba(0,180,216,0.15); }
        .action-card i { font-size:2rem; color:#00B4D8; margin-bottom:1rem; display:block; }
        .action-card h3 { margin-bottom:0.5rem; }
        .action-card p { color:#90CAF9; font-size:0.85rem; }
        .role-badge { display:inline-block; background:rgba(0,180,216,0.2); border:1px solid #00B4D8; color:#00B4D8; padding:0.3rem 0.8rem; border-radius:20px; font-size:0.8rem; margin-top:0.5rem; }
        footer { text-align:center; padding:2rem; border-top:1px solid rgba(0,180,216,0.2); color:#6B6B6B; margin-top:4rem; }
    </style>
</head>
<body>
<!-- Dans le navbar du dashboard -->
<nav class="navbar">
    <div class="logo">
        <i class="fas fa-leaf"></i>
        <h1>Eco<span style="color:white">Ride</span></h1>
    </div>
    <div class="nav-right">
        <a href="<?= BASE_URL ?>controllers/UserController.php?action=profile" class="btn-nav btn-profile">
            <i class="fas fa-user-circle"></i> Mon Profil
        </a>
        <a href="<?= BASE_URL ?>controllers/UserController.php?action=logout" class="btn-nav btn-logout">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>
</nav>

<div class="dashboard-container">
    <div class="welcome-section">
        <h2>Bonjour, <span class="highlight"><?= htmlspecialchars($_SESSION['user_prenom']) ?> !</span> 👋</h2>
        <p>Bienvenue sur votre espace Eco Ride</p>
        <div class="role-badge">
            <?php if ($_SESSION['user_role'] === 'conducteur'): ?>
                <i class="fas fa-car"></i> Conducteur
            <?php else: ?>
                <i class="fas fa-user"></i> Passager
            <?php endif; ?>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-route"></i>
            <h3>0</h3>
            <p>Trajets effectués</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-calendar-check"></i>
            <h3>0</h3>
            <p>Réservations</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-star"></i>
            <h3>—</h3>
            <p>Note moyenne</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-leaf"></i>
            <h3>0 kg</h3>
            <p>CO₂ économisé</p>
        </div>
    </div>

    <div class="actions-grid">
        <a href="#" class="action-card">
            <i class="fas fa-search"></i>
            <h3>Rechercher un trajet</h3>
            <p>Trouvez un covoiturage près de chez vous</p>
        </a>
        <?php if ($_SESSION['user_role'] === 'conducteur'): ?>
        <a href="#" class="action-card">
            <i class="fas fa-plus-circle"></i>
            <h3>Proposer un trajet</h3>
            <p>Partagez votre trajet avec des passagers</p>
        </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>controllers/UserController.php?action=profile" class="action-card">
            <i class="fas fa-user-edit"></i>
            <h3>Mon Profil</h3>
            <p>Modifier vos informations personnelles</p>
        </a>
        <a href="#" class="action-card">
            <i class="fas fa-history"></i>
            <h3>Historique</h3>
            <p>Voir vos trajets et réservations passés</p>
        </a>
    </div>
</div>

<footer>
    <p><i class="fas fa-leaf"></i> Eco Ride by Echo Group © 2025 - Covoiturage Intelligent et Écologique</p>
</footer>
</body>
</html>