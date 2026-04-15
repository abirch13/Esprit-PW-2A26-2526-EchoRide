login.php:<?php
// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: http://localhost/projetG/controllers/UserController.php?action=showLoginForm');
    exit();
}

// Définir BASE_URL
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/projetG/');
}

$profileErrors  = $_SESSION['profile_errors']    ?? [];
$profileOld     = $_SESSION['profile_old_input'] ?? [];
$profileSuccess = $_SESSION['profile_success']   ?? '';
$pwdErrors      = $_SESSION['pwd_errors']        ?? [];

unset($_SESSION['profile_errors'], $_SESSION['profile_old_input'],
      $_SESSION['profile_success'], $_SESSION['pwd_errors']);

$user = [
    'id' => $_SESSION['user_id'],
    'prenom' => $_SESSION['user_prenom'],
    'nom' => $_SESSION['user_nom'],
    'email' => $_SESSION['user_email'],
    'role' => $_SESSION['user_role'],
    'telephone' => $_SESSION['user_telephone'] ?? ''
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Ride - Mon Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Vos styles existants */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins','Segoe UI',sans-serif; background:linear-gradient(135deg,#0A2F44 0%,#0D1F3A 100%); min-height:100vh; color:#fff; }
        .navbar { background:rgba(10,47,68,0.95); backdrop-filter:blur(12px); padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(0,180,216,0.3); }
        .logo { display:flex; align-items:center; gap:12px; }
        .logo i { font-size:32px; color:#00B4D8; }
        .logo h1 { font-size:1.8rem; background:linear-gradient(135deg,#00B4D8,#48CAE4); -webkit-background-clip:text; background-clip:text; color:transparent; }
        .nav-right { display:flex; align-items:center; gap:1rem; }
        .btn-nav { padding:0.5rem 1rem; border-radius:20px; text-decoration:none; font-size:0.9rem; transition:all 0.3s; }
        .btn-back { background:rgba(0,180,216,0.2); color:#00B4D8; border:1px solid rgba(0,180,216,0.3); }
        .btn-logout { background:rgba(255,68,68,0.2); color:#ff6b6b; border:1px solid rgba(255,68,68,0.3); }
        .btn-profile { background:rgba(0,180,216,0.2); color:#00B4D8; border:1px solid rgba(0,180,216,0.3); }
        .btn-back:hover, .btn-profile:hover { background:rgba(0,180,216,0.35); }
        .btn-logout:hover { background:rgba(255,68,68,0.35); }
        .profile-container { max-width:900px; margin:3rem auto; padding:0 2rem; }
        .profile-header { text-align:center; margin-bottom:2.5rem; }
        .avatar { width:90px; height:90px; background:rgba(0,180,216,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; border:3px solid #00B4D8; }
        .avatar i { font-size:2.5rem; color:#00B4D8; }
        .profile-header h2 { font-size:1.8rem; }
        .profile-header p { color:#90CAF9; }
        .role-badge { display:inline-block; background:rgba(0,180,216,0.2); border:1px solid #00B4D8; color:#00B4D8; padding:0.3rem 0.8rem; border-radius:20px; font-size:0.8rem; margin-top:0.5rem; }
        .profile-grid { display:grid; grid-template-columns:1fr 1fr; gap:2rem; }
        @media(max-width:768px) { .profile-grid { grid-template-columns:1fr; } }
        .card { background:rgba(13,31,45,0.9); border-radius:20px; padding:2rem; border:1px solid rgba(0,180,216,0.2); }
        .card h3 { color:#00B4D8; margin-bottom:1.5rem; display:flex; align-items:center; gap:10px; font-size:1.2rem; }
        .form-group { margin-bottom:1.2rem; }
        .form-group label { display:block; margin-bottom:0.5rem; color:#90CAF9; font-size:0.9rem; }
        .form-group label i { margin-right:8px; color:#00B4D8; }
        .form-group input { width:100%; padding:0.8rem 1rem; border-radius:12px; border:1px solid rgba(0,180,216,0.3); background:rgba(10,47,68,0.8); color:white; font-size:0.95rem; }
        .form-group input:focus { outline:none; border-color:#00B4D8; box-shadow:0 0 10px rgba(0,180,216,0.2); }
        .form-group input.error-field { border-color:#ff4444; }
        .error-msg { color:#ff6b6b; font-size:0.8rem; margin-top:4px; display:block; }
        .alert { padding:0.8rem 1.2rem; border-radius:12px; margin-bottom:1.5rem; display:flex; align-items:center; gap:10px; font-size:0.9rem; }
        .alert-success { background:rgba(0,200,100,0.15); border:1px solid rgba(0,200,100,0.4); color:#4cff9a; }
        .alert-error { background:rgba(255,68,68,0.15); border:1px solid rgba(255,68,68,0.4); color:#ff6b6b; }
        .btn-submit { background:linear-gradient(135deg,#00B4D8,#0077B6); color:white; padding:0.8rem 1.5rem; border:none; border-radius:30px; cursor:pointer; font-weight:600; width:100%; font-size:1rem; transition:all 0.3s; margin-top:0.5rem; }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 5px 20px rgba(0,180,216,0.3); }
        .info-text { color:#6B6B6B; font-size:0.78rem; margin-bottom:1rem; }
        .info-text i { color:#00B4D8; }
        footer { text-align:center; padding:2rem; border-top:1px solid rgba(0,180,216,0.2); color:#6B6B6B; margin-top:4rem; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">
        <i class="fas fa-leaf"></i>
        <h1>Eco<span style="color:white">Ride</span></h1>
    </div>
    <div class="nav-right">
        <a href="<?= BASE_URL ?>controllers/UserController.php?action=dashboard" class="btn-nav btn-back">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
        <a href="<?= BASE_URL ?>controllers/UserController.php?action=logout" class="btn-nav btn-logout">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>
</nav>

<div class="profile-container">
    <div class="profile-header">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <h2><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h2>
        <p><?= htmlspecialchars($user['email']) ?></p>
        <span class="role-badge">
            <?php if ($user['role'] === 'conducteur'): ?>
                <i class="fas fa-car"></i> Conducteur
            <?php else: ?>
                <i class="fas fa-user"></i> Passager
            <?php endif; ?>
        </span>
    </div>

    <?php if ($profileSuccess): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($profileSuccess) ?></div>
    <?php endif; ?>

    <div class="profile-grid">
        <!-- MODIFIER PROFIL -->
        <div class="card">
            <h3><i class="fas fa-user-edit"></i> Modifier mes informations</h3>
            <?php if (!empty($profileErrors['global'])): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($profileErrors['global']) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= BASE_URL ?>controllers/UserController.php?action=updateProfile">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Prénom *</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($profileOld['prenom'] ?? $user['prenom']) ?>">
                    <?php if (isset($profileErrors['prenom'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($profileErrors['prenom']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nom *</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($profileOld['nom'] ?? $user['nom']) ?>">
                    <?php if (isset($profileErrors['nom'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($profileErrors['nom']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="text" name="email" value="<?= htmlspecialchars($profileOld['email'] ?? $user['email']) ?>">
                    <?php if (isset($profileErrors['email'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($profileErrors['email']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Téléphone *</label>
                    <input type="text" name="telephone" value="<?= htmlspecialchars($profileOld['telephone'] ?? $user['telephone']) ?>">
                    <?php if (isset($profileErrors['telephone'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($profileErrors['telephone']) ?></span>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Sauvegarder</button>
            </form>
        </div>

        <!-- CHANGER MOT DE PASSE -->
        <div class="card">
            <h3><i class="fas fa-key"></i> Changer le mot de passe</h3>
            <p class="info-text"><i class="fas fa-info-circle"></i> Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.</p>
            <?php if (!empty($pwdErrors['global'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($pwdErrors['global']) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= BASE_URL ?>controllers/UserController.php?action=changePassword">
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Mot de passe actuel *</label>
                    <input type="password" name="current_password">
                    <?php if (isset($pwdErrors['current_password'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($pwdErrors['current_password']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Nouveau mot de passe *</label>
                    <input type="password" name="new_password">
                    <?php if (isset($pwdErrors['new_password'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($pwdErrors['new_password']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Confirmer le nouveau *</label>
                    <input type="password" name="confirm_password">
                    <?php if (isset($pwdErrors['confirm_password'])): ?>
                        <span class="error-msg"><?= htmlspecialchars($pwdErrors['confirm_password']) ?></span>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-key"></i> Changer le mot de passe</button>
            </form>
        </div>
    </div>
</div>

<footer>
    <p><i class="fas fa-leaf"></i> Eco Ride by Echo Group © 2025</p>
</footer>
<script src="<?= BASE_URL ?>views/frontoffice/js/profile.validation.js"></script>
</body>
</html>