<?php
// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'controllers/AdminController.php?action=showLogin');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Ride - Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0A2F44 0%, #0D1F3A 100%);
            min-height: 100vh;
            color: #FFFFFF;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(10, 47, 68, 0.95);
            backdrop-filter: blur(12px);
            position: fixed;
            height: 100vh;
            padding: 2rem 1rem;
            overflow-y: auto;
            border-right: 1px solid #00B4D8;
            z-index: 100;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #00B4D8;
        }

        .logo i {
            font-size: 32px;
            color: #00B4D8;
        }

        .logo h2 {
            font-size: 1.5rem;
        }

        .logo span {
            color: #00B4D8;
        }

        .nav-menu {
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.8rem 1rem;
            color: #FFFFFF;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: all 0.3s;
            cursor: pointer;
        }

        .nav-item i {
            width: 24px;
            color: #6B6B6B;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(0, 180, 216, 0.2);
            color: #00B4D8;
        }

        .nav-item:hover i, .nav-item.active i {
            color: #00B4D8;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.8rem 1rem;
            color: #ff6b6b;
            text-decoration: none;
            border-radius: 12px;
            margin-top: 2rem;
            transition: all 0.3s;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1rem;
        }

        .logout-btn i {
            width: 24px;
            color: #ff6b6b;
        }

        .logout-btn:hover {
            background: rgba(255, 68, 68, 0.2);
            color: #ff8888;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .top-bar h1 {
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-top {
            background: rgba(0, 180, 216, 0.2);
            color: #00B4D8;
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .btn-top:hover {
            background: rgba(0, 180, 216, 0.3);
            transform: translateX(-5px);
        }

        /* Stats Cards */
        .stats-grid {
            display: flex;
            flex-wrap: nowrap;
            gap: 1.5rem;
            margin-bottom: 2rem;
            justify-content: flex-start;
            overflow-x: auto;
        }

        .stat-card {
            background: rgba(13, 31, 45, 0.9);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(0, 180, 216, 0.3);
            transition: all 0.3s;
            min-width: 180px;
            flex: 1;
        }

        .stat-card:hover {
            border-color: #00B4D8;
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 2rem;
            color: #00B4D8;
            margin-bottom: 0.5rem;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #00B4D8;
        }

        .stat-card .label {
            color: #90CAF9;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }

        /* Actions Bar */
        .actions-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .search-box {
            position: relative;
            flex: 1;
            max-width: 300px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6B6B6B;
        }

        .search-box input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            border-radius: 30px;
            border: 1px solid rgba(0, 180, 216, 0.3);
            background: rgba(13, 31, 45, 0.8);
            color: white;
        }

        .filter-select {
            padding: 0.8rem 1rem;
            border-radius: 30px;
            border: 1px solid rgba(0, 180, 216, 0.3);
            background: rgba(13, 31, 45, 0.8);
            color: white;
            cursor: pointer;
        }

        /* Table */
        .table-container {
            background: rgba(13, 31, 45, 0.8);
            border-radius: 20px;
            overflow-x: auto;
            border: 1px solid rgba(0, 180, 216, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 1rem;
            text-align: left;
        }

        th {
            background: rgba(0, 180, 216, 0.15);
            color: #00B4D8;
            font-weight: 600;
        }

        tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tr:hover {
            background: rgba(0, 180, 216, 0.05);
        }

        /* Badges */
        .badge {
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            display: inline-block;
        }

        .badge-active {
            background: rgba(0, 255, 136, 0.15);
            color: #00ff88;
        }

        .badge-inactive {
            background: rgba(255, 68, 68, 0.15);
            color: #ff6666;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-icon {
            background: transparent;
            border: none;
            padding: 0.3rem 0.6rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-icon.edit {
            color: #00B4D8;
        }

        .btn-icon.edit:hover {
            background: rgba(0, 180, 216, 0.2);
        }

        .btn-icon.details {
            color: #ffa500;
        }

        .btn-icon.details:hover {
            background: rgba(255, 165, 0, 0.2);
        }

        .btn-icon.ban {
            color: #ff4444;
        }

        .btn-icon.ban:hover {
            background: rgba(255, 68, 68, 0.2);
        }

        .btn-icon.unban {
            color: #00ff88;
        }

        .btn-icon.unban:hover {
            background: rgba(0, 255, 136, 0.2);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(8px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #0D1F2D;
            padding: 2rem;
            border-radius: 24px;
            width: 90%;
            max-width: 800px;
            border: 1px solid #00B4D8;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-content h2 {
            color: #00B4D8;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-section {
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 1rem;
        }

        .modal-section h3 {
            color: #00B4D8;
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-section .empty {
            color: #6B6B6B;
            font-style: italic;
            padding: 0.5rem;
        }

        .detail-item {
            background: rgba(10, 47, 68, 0.5);
            padding: 0.5rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .detail-item strong {
            color: #00B4D8;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #90CAF9;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 0.8rem;
            border-radius: 12px;
            border: 1px solid rgba(0, 180, 216, 0.3);
            background: rgba(10, 47, 68, 0.8);
            color: white;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn-save {
            background: linear-gradient(135deg, #00B4D8, #0077B6);
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            flex: 1;
        }

        .btn-cancel, .close-modal {
            background: rgba(255, 68, 68, 0.2);
            border: 1px solid #ff4444;
            color: #ff4444;
            padding: 0.7rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            flex: 1;
        }

        .detail-badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }

        .badge-vehicle { background: rgba(0,180,216,0.2); color: #00B4D8; }
        .badge-trip { background: rgba(0,255,136,0.2); color: #00ff88; }
        .badge-reclamation { background: rgba(255,165,0,0.2); color: #ffa500; }
        .badge-event { background: rgba(255,68,68,0.2); color: #ff6666; }
        .badge-lost { background: rgba(255,68,68,0.2); color: #ff6666; }

        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #00B4D8, #0077B6);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            z-index: 1100;
            animation: slideIn 0.3s, fadeOut 0.3s 2.7s;
        }

        .toast.error {
            background: linear-gradient(135deg, #ff4444, #cc0000);
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            to { opacity: 0; visibility: hidden; }
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6B6B6B;
        }

        footer {
            text-align: center;
            padding: 2rem;
            border-top: 1px solid rgba(0, 180, 216, 0.2);
            color: #6B6B6B;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
            .stats-grid {
                flex-wrap: wrap;
            }
            .stat-card {
                min-width: auto;
            }
            .actions-bar {
                flex-direction: column;
                align-items: stretch;
            }
            .search-box {
                max-width: 100%;
            }
            .top-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div style="display: flex;">
        <!-- Sidebar Gauche -->
        <div class="sidebar">
            <div>
                <div class="logo">
                    <i class="fas fa-leaf"></i>
                    <h2>ECO<span>RIDE</span></h2>
                </div>
                <div class="nav-menu">
                    <div class="nav-item active" data-page="dashboard">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </div>
                    <div class="nav-item" data-page="passagers">
                        <i class="fas fa-users"></i> Passagers
                    </div>
                </div>
            </div>
            <a href="<?= BASE_URL ?>controllers/AdminController.php?action=logout" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h1 id="pageTitle"><i class="fas fa-chart-line"></i> Dashboard</h1>
                <a href="<?= BASE_URL ?>controllers/UserController.php?action=showLoginForm" class="btn-top">
                    <i class="fas fa-home"></i> Retour accueil
                </a>
            </div>

            <!-- Dashboard Page -->
            <div id="dashboardPage">
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <div class="number"><?= $stats['total_passagers'] ?? 0 ?></div>
                        <div class="label">Passagers total</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-check"></i>
                        <div class="number"><?= $stats['active_passagers'] ?? 0 ?></div>
                        <div class="label">Passagers actifs</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-slash"></i>
                        <div class="number"><?= $stats['inactive_passagers'] ?? 0 ?></div>
                        <div class="label">Passagers inactifs</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-shield"></i>
                        <div class="number"><?= $stats['total_admins'] ?? 0 ?></div>
                        <div class="label">Administrateurs</div>
                    </div>
                </div>
            </div>

            <!-- Passagers Page -->
            <div id="passagersPage" style="display: none;">
                <div class="actions-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Rechercher un passager...">
                    </div>
                    <div class="filter-group">
                        <select id="statusFilter" class="filter-select">
                            <option value="all">Tous les statuts</option>
                            <option value="actif">Actifs</option>
                            <option value="inactif">Inactifs</option>
                        </select>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Statut</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="passagersTableBody">
                            <?php foreach ($passagers as $passager): ?>
                            <tr data-status="<?= $passager['statut'] ?>">
                                <td><?= $passager['id'] ?></td>
                                <td><strong><?= htmlspecialchars($passager['prenom'] . ' ' . $passager['nom']) ?></strong></td>
                                <td><?= htmlspecialchars($passager['email']) ?></td>
                                <td><?= htmlspecialchars($passager['telephone'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= $passager['statut'] === 'actif' ? 'badge-active' : 'badge-inactive' ?>">
                                        <?= $passager['statut'] === 'actif' ? 'Actif' : 'Banni' ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($passager['created_at'])) ?></td>
                                <td class="action-buttons">
                                    <button class="btn-icon details" onclick="showPassagerDetails(<?= $passager['id'] ?>)">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </button>
                                    <button class="btn-icon edit" onclick="editPassager(<?= $passager['id'] ?>)">
                                        <i class="fas fa-edit"></i> Modifier
                                    </button>
                                    <?php if ($passager['statut'] === 'actif'): ?>
                                        <button class="btn-icon ban" onclick="banPassager(<?= $passager['id'] ?>)">
                                            <i class="fas fa-ban"></i> Bannir
                                        </button>
                                    <?php else: ?>
                                        <button class="btn-icon unban" onclick="unbanPassager(<?= $passager['id'] ?>)">
                                            <i class="fas fa-check-circle"></i> Réactiver
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($passagers)): ?>
                            <tr>
                                <td colspan="7"><div class="empty-state">Aucun passager inscrit</div></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p><i class="fas fa-leaf"></i> Eco Ride by Echo Group © 2025 - Panel Administrateur</p>
    </footer>

    <!-- Modal Détails Passager -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <h2><i class="fas fa-user-circle"></i> Détails du passager</h2>
            <div id="detailsContent"></div>
            <button class="close-modal" onclick="closeDetailsModal()">Fermer</button>
        </div>
    </div>

    <!-- Modal Modifier Passager -->
    <div id="passagerModal" class="modal">
        <div class="modal-content">
            <h2 id="modalTitle"><i class="fas fa-user-edit"></i> Modifier le passager</h2>
            <form id="passagerForm" method="POST" action="<?= BASE_URL ?>controllers/AdminController.php?action=editPassager">
                <input type="hidden" id="passagerId" name="id">
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" id="prenom" name="prenom" >
                </div>
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" id="nom" name="nom" >
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="text" id="email" name="email" >
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" id="telephone" name="telephone">
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <select id="statut" name="statut">
                        <option value="actif">Actif</option>
                        <option value="inactif">Banni</option>
                    </select>
                </div>
                <div class="modal-buttons">
                    <button type="submit" class="btn-save">Enregistrer</button>
                    <button type="button" class="btn-cancel" onclick="closePassagerModal()">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Navigation entre les pages
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
                
                const page = this.dataset.page;
                
                document.getElementById('dashboardPage').style.display = page === 'dashboard' ? 'block' : 'none';
                document.getElementById('passagersPage').style.display = page === 'passagers' ? 'block' : 'none';
                
                const titles = {
                    dashboard: 'Dashboard',
                    passagers: 'Gestion des Passagers'
                };
                document.getElementById('pageTitle').innerHTML = `<i class="fas ${page === 'dashboard' ? 'fa-chart-line' : 'fa-users'}"></i> ${titles[page]}`;
            });
        });

        // Filtres
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const statusValue = statusFilter ? statusFilter.value : 'all';
            const rows = document.querySelectorAll('#passagersTableBody tr');
            
            rows.forEach(row => {
                if (row.cells.length < 2) return;
                const name = row.cells[1]?.innerText.toLowerCase() || '';
                const email = row.cells[2]?.innerText.toLowerCase() || '';
                const status = row.getAttribute('data-status') || '';
                
                let matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
                let matchesStatus = statusValue === 'all' || status === statusValue;
                
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterTable);
        if (statusFilter) statusFilter.addEventListener('change', filterTable);

        // Afficher les détails
        function showPassagerDetails(userId) {
            fetch('<?= BASE_URL ?>controllers/AdminController.php?action=getPassagerDetails&id=' + userId)
                .then(response => response.json())
                .then(data => {
                    const content = document.getElementById('detailsContent');
                    const user = data.user;
                    
                    let html = `
                        <div class="modal-section">
                            <h3><i class="fas fa-user"></i> Informations personnelles</h3>
                            <div class="detail-item"><strong>ID:</strong> ${user.id}</div>
                            <div class="detail-item"><strong>Nom:</strong> ${user.prenom} ${user.nom}</div>
                            <div class="detail-item"><strong>Email:</strong> ${user.email}</div>
                            <div class="detail-item"><strong>Téléphone:</strong> ${user.telephone || 'Non renseigné'}</div>
                            <div class="detail-item"><strong>Statut:</strong> ${user.statut === 'actif' ? 'Actif' : 'Banni'}</div>
                            <div class="detail-item"><strong>Date d'inscription:</strong> ${new Date(user.created_at).toLocaleDateString('fr-FR')}</div>
                        </div>
                    `;
                    
                    // Véhicules
                    html += `<div class="modal-section"><h3><i class="fas fa-car"></i> Véhicules <span class="detail-badge badge-vehicle">${data.vehicles.length}</span></h3>`;
                    if (data.vehicles.length > 0) {
                        data.vehicles.forEach(v => {
                            html += `<div class="detail-item"><strong>${v.brand} ${v.model}</strong> - ${v.plate} - ${v.color} - ${v.seats} places</div>`;
                        });
                    } else {
                        html += `<div class="empty">Aucun véhicule enregistré</div>`;
                    }
                    html += `</div>`;
                    
                    // Trajets
                    html += `<div class="modal-section"><h3><i class="fas fa-route"></i> Trajets <span class="detail-badge badge-trip">${data.trips.length}</span></h3>`;
                    if (data.trips.length > 0) {
                        data.trips.forEach(t => {
                            html += `<div class="detail-item"><strong>${t.departure} → ${t.arrival}</strong> - ${t.date} ${t.time} - ${t.price} DT - ${t.available}/${t.seats} places</div>`;
                        });
                    } else {
                        html += `<div class="empty">Aucun trajet proposé</div>`;
                    }
                    html += `</div>`;
                    
                    // Réclamations
                    html += `<div class="modal-section"><h3><i class="fas fa-exclamation-triangle"></i> Réclamations <span class="detail-badge badge-reclamation">${data.reclamations.length}</span></h3>`;
                    if (data.reclamations.length > 0) {
                        data.reclamations.forEach(r => {
                            html += `<div class="detail-item"><strong>${r.title || 'Sans titre'}</strong> - ${r.status || 'En attente'} - ${new Date(r.created_at).toLocaleDateString('fr-FR')}</div>`;
                        });
                    } else {
                        html += `<div class="empty">Aucune réclamation</div>`;
                    }
                    html += `</div>`;
                    
                    // Événements
                    html += `<div class="modal-section"><h3><i class="fas fa-calendar-alt"></i> Événements <span class="detail-badge badge-event">${data.events.length}</span></h3>`;
                    if (data.events.length > 0) {
                        data.events.forEach(e => {
                            html += `<div class="detail-item"><strong>${e.title || 'Sans titre'}</strong> - ${e.date || 'Date non définie'}</div>`;
                        });
                    } else {
                        html += `<div class="empty">Aucun événement</div>`;
                    }
                    html += `</div>`;
                    
                    // Objets perdus/trouvés
                    html += `<div class="modal-section"><h3><i class="fas fa-search"></i> Objets perdus/trouvés <span class="detail-badge badge-lost">${data.lost_found.length}</span></h3>`;
                    if (data.lost_found.length > 0) {
                        data.lost_found.forEach(l => {
                            html += `<div class="detail-item"><strong>${l.item_name || 'Objet'}</strong> - ${l.status || 'En cours'} - ${new Date(l.created_at).toLocaleDateString('fr-FR')}</div>`;
                        });
                    } else {
                        html += `<div class="empty">Aucun objet signalé</div>`;
                    }
                    html += `</div>`;
                    
                    content.innerHTML = html;
                    document.getElementById('detailsModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors du chargement des détails');
                });
        }

        function closeDetailsModal() {
            document.getElementById('detailsModal').style.display = 'none';
        }

        // Modification passager
        function editPassager(id) {
            fetch('<?= BASE_URL ?>controllers/AdminController.php?action=getPassager&id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Modifier le passager';
                    document.getElementById('passagerId').value = data.id;
                    document.getElementById('prenom').value = data.prenom;
                    document.getElementById('nom').value = data.nom;
                    document.getElementById('email').value = data.email;
                    document.getElementById('telephone').value = data.telephone || '';
                    document.getElementById('statut').value = data.statut;
                    document.getElementById('passagerModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors du chargement des données');
                });
        }

        // Bannir un passager
        function banPassager(id) {
            if (confirm('Êtes-vous sûr de vouloir BANNIR ce passager ? Il ne pourra plus se connecter.')) {
                window.location.href = '<?= BASE_URL ?>controllers/AdminController.php?action=banPassager&id=' + id;
            }
        }

        // Réactiver un passager banni
        function unbanPassager(id) {
            if (confirm('Êtes-vous sûr de vouloir RÉACTIVER ce passager ? Il pourra à nouveau se connecter.')) {
                window.location.href = '<?= BASE_URL ?>controllers/AdminController.php?action=unbanPassager&id=' + id;
            }
        }

        function closePassagerModal() {
            document.getElementById('passagerModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const passagerModal = document.getElementById('passagerModal');
            const detailsModal = document.getElementById('detailsModal');
            if (event.target === passagerModal) passagerModal.style.display = 'none';
            if (event.target === detailsModal) detailsModal.style.display = 'none';
        }

        // Toast messages
        <?php if (isset($_SESSION['admin_success'])): ?>
            showToast('<?= $_SESSION['admin_success'] ?>');
            <?php unset($_SESSION['admin_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['admin_error'])): ?>
            showToast('<?= $_SESSION['admin_error'] ?>', 'error');
            <?php unset($_SESSION['admin_error']); ?>
        <?php endif; ?>

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = 'toast';
            if (type === 'error') toast.classList.add('error');
            toast.innerHTML = `<i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'}"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
    </script>
    <script src="<?= BASE_URL ?>views/backoffice/js/admin_dashboard.validation.js"></script>
</body>
</html>