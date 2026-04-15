<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Ride - Modifier Utilisateur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins','Segoe UI',sans-serif; background:#0A2F44; color:#fff; min-height:100vh; display:flex; }
        .sidebar { width:260px; background:#1a2a3a; position:fixed; height:100vh; padding:1.5rem 1rem; overflow-y:auto; border-right:1px solid #00B4D8; display:flex; flex-direction:column; }
        .sidebar-logo { display:flex; align-items:center; gap:10px; margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px solid #00B4D8; }
        .sidebar-logo i { font-size:28px; color:#00B4D8; }
        .sidebar-logo h2 { font-size:1.3rem; }
        .sidebar-logo span { color:#00B4D8; }
        .admin-info { background:rgba(0,180,216,0.1); border-radius:12px; padding:0.8rem; margin-bottom:1.5rem; text-align:center; border:1px solid rgba(0,180,216,0.2); }
        .admin-info i { font-size:1.5rem; color:#00B4D8; display:block; margin-bottom:0.3rem; }
        .admin-info small { color:#6B6B6B; font-size:0.75rem; display:block; }
        .nav-section { color:#6B6B6B; font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; margin:1rem 0 0.5rem 0.5rem; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:0.75rem 1rem; color:#fff; text-decoration:none; border-radius:12px; margin-bottom:0.3rem; transition:all 0.3s; font-size:0.9rem; }
        .nav-item i { width:20px; color:#6B6B6B; }
        .nav-item:hover, .nav-item.active { background:rgba(0,180,216,0.2); color:#00B4D8; }
        .nav-item:hover i, .nav-item.active i { color:#00B4D8; }
        .sidebar-footer { margin-top:auto; padding-top:1rem; border-top:1px solid rgba(255,255,255,0.1); }
        .logout-btn { display:flex; align-items:center; gap:10px; padding:0.75rem 1rem; color:#ff6b6b; text-decoration:none; border-radius:12px; transition:all 0.3s; font-size:0.9rem; }
        .logout-btn:hover { background:rgba(255,68,68,0.2); }
        .main-content { margin-left:260px; padding:2rem; flex:1; }
        .top-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; padding-bottom:1rem; border-bottom:1px solid rgba(255,255,255,0.1); }
        .top-bar h1 { font-size:1.8rem; display:flex; align-items:center; gap:10px; }
        .top-bar h1 i { color:#ffa500; }
        .back-btn { background:rgba(0,180,216,0.2); color:#00B4D8; padding:0.5rem 1.2rem; border-radius:20px; text-decoration:none; font-size:0.85rem; border:1px solid rgba(0,180,216,0.3); display:flex; align-items:center; gap:8px; transition:all 0.3s; }
        .back-btn:hover { background:rgba(0,180,216,0.35); }
        .form-card { background:rgba(13,31,45,0.9); border-radius:20px; padding:2rem; border:1px solid rgba(255,165,0,0.2); max-width:700px; }
        .form-card .card-title { color:#ffa500; margin-bottom:1.5rem; display:flex; align-items:center; gap:10px; font-size:1.2rem; }
        .user-info-banner { background:rgba(255,165,0,0.1); border:1px solid rgba(255,165,0,0.3); border-radius:12px; padding:1rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:12px; }
        .user-info-banner i { font-size:2rem; color:#ffa500; }
        .user-info-banner strong { display:block; font-size:1rem; }
        .user-info-banner small { color:#6B6B6B; font-size:0.8rem; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1.2rem; }
        .form-group { margin-bottom:1.3rem; }
        .form-group label { display:block; margin-bottom:0.5rem; color:#90CAF9; font-size:0.9rem; }
        .form-group label i { margin-right:8px; color:#00B4D8; }
        .form-group input, .form-group select { width:100%; padding:0.85rem 1rem; border-radius:12px; border:1px solid rgba(0,180,216,0.3); background:rgba(10,47,68,0.8); color:white; font-size:0.95rem; transition:all 0.3s; }
        .form-group input:focus, .form-group select:focus { outline:none; border-color:#00B4D8; box-shadow:0 0 10px rgba(0,180,216,0.2); }
        .form-group input.error-field { border-color:#ff4444; }
        .form-group select option { background:#0A2F44; }
        .error-msg { color:#ff6b6b; font-size:0.8rem; margin-top:4px; display:block; }
        .alert { padding:0.8rem 1.2rem; border-radius:12px; margin-bottom:1.5rem; display:flex; align-items:center; gap:10px; font-size:0.9rem; }
        .alert-error { background:rgba(255,68,68,0.15); border:1px solid rgba(255,68,68,0.4); color:#ff6b6b; }
        .form-actions { display:flex; gap:1rem; margin-top:1rem; }
        .btn-submit { background:linear-gradient(135deg,#ffa500,#e67e00); color:white; padding:0.85rem 2rem; border:none; border-radius:30px; cursor:pointer; font-weight:600; font-size:1rem; transition:all 0.3s; }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 5px 20px rgba(255,165,0,0.3); }
        .btn-cancel { background:rgba(255,255,255,0.1); color:#90CAF9; padding:0.85rem 2rem; border:1px solid rgba(255,255,255,0.2); border-radius:30px; cursor:pointer; font-size:1rem; transition:all 0.3s; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
        .btn-cancel:hover { background:rgba(255,255,255,0.2); }
        .readonly-field { opacity:0.6; cursor:not-allowed; }
        .hint { color:#6B6B6B; font-size:0.78rem; margin-top:4px; display:block; }
    </style>
</head>
<body>
<?php
$errors   = $_SESSION['edit_errors']    ?? [];
$oldInput = $_SESSION['edit_old_input'] ?? [];
unset($_SESSION['edit_errors'], $_SESSION['edit_old_input']);

// Si old_input existe, utiliser ses valeurs, sinon utiliser les données de la BDD
$val = function(string $field) use ($oldInput, $user): string {
    return htmlspecialchars($oldInput[$field] ?? $user[$field] ?? '');
};
?>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <i class="fas fa-leaf"></i>
        <h2>Eco<span>Ride</span></h2>
    </div>
    <div class="admin-info">
        <i class="fas fa-user-shield"></i>
        <strong><?= htmlspecialchars($_SESSION['admin_nom']) ?></strong>
        <small><?= htmlspecialchars($_SESSION['admin_email']) ?></small>
    </div>
    <span class="nav-section">Navigation</span>
    <a href="<?= BASE_URL ?>controllers/AdminController.php?action=dashboard" class="nav-item">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="<?= BASE_URL ?>controllers/AdminController.php?action=listUsers" class="nav-item active">
        <i class="fas fa-users"></i> Utilisateurs
    </a>
    <a href="<?= BASE_URL ?>controllers/AdminController.php?action=showAddUser" class="nav-item">
        <i class="fas fa-user-plus"></i> Ajouter utilisateur
    </a>
    <span class="nav-section">Site</span>
    <a href="<?= BASE_URL ?>controllers/UserController.php?action=index" class="nav-item">
        <i class="fas fa-globe"></i> Voir le site
    </a>
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>controllers/AdminController.php?action=logout" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>
</aside>

<!-- MAIN -->
<main class="main-content">
    <div class="top-bar">
        <h1><i class="fas fa-user-edit"></i> Modifier l'Utilisateur</h1>
        <a href="<?= BASE_URL ?>controllers/AdminController.php?action=listUsers" class="back-btn">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="form-card">
        <div class="user-info-banner">
            <i class="fas fa-user-circle"></i>
            <div>
                <strong><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></strong>
                <small>ID #<?= $user['id'] ?> • Inscrit le <?= date('d/m/Y', strtotime($user['created_at'])) ?></small>
            </div>
        </div>

        <?php if (!empty($errors['global'])): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($errors['global']) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>controllers/AdminController.php?action=editUser" novalidate>
            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Prénom *</label>
                    <input type="text" name="prenom"
                           value="<?= $val('prenom') ?>"
                           class="<?= isset($errors['prenom']) ? 'error-field' : '' ?>">
                    <?php if (isset($errors['prenom'])): ?>
                        <span class="error-msg"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($errors['prenom']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nom *</label>
                    <input type="text" name="nom"
                           value="<?= $val('nom') ?>"
                           class="<?= isset($errors['nom']) ? 'error-field' : '' ?>">
                    <?php if (isset($errors['nom'])): ?>
                        <span class="error-msg"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($errors['nom']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email *</label>
                <input type="text" name="email"
                       value="<?= $val('email') ?>"
                       class="<?= isset($errors['email']) ? 'error-field' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="error-msg"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> Téléphone *</label>
                <input type="text" name="telephone"
                       value="<?= $val('telephone') ?>"
                       class="<?= isset($errors['telephone']) ? 'error-field' : '' ?>">
                <?php if (isset($errors['telephone'])): ?>
                    <span class="error-msg"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($errors['telephone']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-id-badge"></i> Rôle *</label>
                    <select name="role" class="<?= isset($errors['role']) ? 'error-field' : '' ?>">
                        <option value="passager"   <?= ($val('role') === 'passager')   ? 'selected' : '' ?>>Passager</option>
                        <option value="conducteur" <?= ($val('role') === 'conducteur') ? 'selected' : '' ?>>Conducteur</option>
                    </select>
                    <?php if (isset($errors['role'])): ?>
                        <span class="error-msg"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($errors['role']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-circle"></i> Statut *</label>
                    <select name="statut" class="<?= isset($errors['statut']) ? 'error-field' : '' ?>">
                        <option value="actif"   <?= ($val('statut') === 'actif')   ? 'selected' : '' ?>>Actif</option>
                        <option value="inactif" <?= ($val('statut') === 'inactif') ? 'selected' : '' ?>>Inactif</option>
                    </select>
                    <?php if (isset($errors['statut'])): ?>
                        <span class="error-msg"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($errors['statut']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer les modifications</button>
                <a href="<?= BASE_URL ?>controllers/AdminController.php?action=listUsers" class="btn-cancel">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</main>
<script src="<?= BASE_URL ?>views/backoffice/js/edit_user.validation.js"></script>
</body>
</html>