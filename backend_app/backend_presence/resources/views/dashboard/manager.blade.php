<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Manager</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header fixe -->
    <header class="header">
        <div class="header-left">
            <div class="logo">
                <i class="fas fa-calendar-check"></i>
                <span>PresenceApp</span>
            </div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher un employé, rapport...">
            </div>
        </div>
        <div class="header-right">
            <div class="notifications">
                <i class="fas fa-bell"></i>
                <span class="badge">5</span>
            </div>
            <div class="user-menu">
                <img src="https://ui-avatars.com/api/?name=Manager&background=3B82F6&color=fff" alt="Avatar" class="avatar">
                <span class="user-name">Manager</span>
                <i class="fas fa-chevron-down"></i>
                <div class="dropdown-menu">
                    <a href="#"><i class="fas fa-user"></i> Profil</a>
                    <a href="#"><i class="fas fa-cog"></i> Paramètres</a>
                    <a href="#"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar gauche -->
    <aside class="sidebar">
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active">
                <i class="fas fa-chart-line"></i>
                <span>Tableau de bord</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Équipe</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-map-marked-alt"></i>
                <span>Carte temps réel</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Planning</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-file-alt"></i>
                <span>Rapports</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="#" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
        </div>
    </aside>

    <!-- Zone principale -->
    <main class="main-content">
        <div class="page-header">
            <h1>Tableau de bord</h1>
            <p class="subtitle">Vue d'ensemble de votre équipe</p>
        </div>

        <!-- KPI Boxes (3 colonnes) -->
        <div class="kpi-grid">
            <div class="kpi-box kpi-success">
                <div class="kpi-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">45</div>
                    <div class="kpi-label">Présents</div>
                    <div class="kpi-trend positive">
                        <i class="fas fa-arrow-up"></i> +5% vs hier
                    </div>
                </div>
            </div>

            <div class="kpi-box kpi-warning">
                <div class="kpi-icon">
                    <i class="fas fa-user-times"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">3</div>
                    <div class="kpi-label">Absents</div>
                    <div class="kpi-trend neutral">
                        <i class="fas fa-minus"></i> Stable
                    </div>
                </div>
            </div>

            <div class="kpi-box kpi-danger">
                <div class="kpi-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">2</div>
                    <div class="kpi-label">Retards</div>
                    <div class="kpi-trend negative">
                        <i class="fas fa-arrow-down"></i> -2 vs hier
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte temps réel -->
        <div class="card map-card">
            <div class="card-header">
                <h2><i class="fas fa-map-marker-alt"></i> Carte temps réel</h2>
                <div class="card-actions">
                    <button class="btn-icon" title="Actualiser">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn-icon" title="Plein écran">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="map-container">
                    <div class="map-placeholder">
                        <i class="fas fa-map"></i>
                        <p>Carte interactive avec positions des employés</p>
                    </div>
                </div>
                <div class="map-legend">
                    <div class="legend-item">
                        <span class="legend-dot active"></span>
                        <span>Actif (32)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot inactive"></span>
                        <span>Inactif (13)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot alert"></span>
                        <span>Hors zone (2)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activité & Alertes (2 colonnes) -->
        <div class="two-column-grid">
            <!-- Activité récente -->
            <div class="card activity-card">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> Activité récente</h2>
                    <a href="#" class="link-see-all">Tout voir</a>
                </div>
                <div class="card-body">
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="https://ui-avatars.com/api/?name=Jean+Dupont&background=10B981&color=fff" alt="Jean">
                            </div>
                            <div class="activity-details">
                                <div class="activity-title">Jean Dupont a pointé</div>
                                <div class="activity-meta">
                                    <span class="activity-time">8:05</span>
                                    <span class="activity-location"><i class="fas fa-map-pin"></i> Bureau principal</span>
                                </div>
                            </div>
                            <div class="activity-status status-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="https://ui-avatars.com/api/?name=Marie+Martin&background=3B82F6&color=fff" alt="Marie">
                            </div>
                            <div class="activity-details">
                                <div class="activity-title">Marie Martin - Départ</div>
                                <div class="activity-meta">
                                    <span class="activity-time">17:00</span>
                                    <span class="activity-location"><i class="fas fa-map-pin"></i> Site client A</span>
                                </div>
                            </div>
                            <div class="activity-status status-info">
                                <i class="fas fa-sign-out-alt"></i>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="https://ui-avatars.com/api/?name=Paul+Bernard&background=F59E0B&color=fff" alt="Paul">
                            </div>
                            <div class="activity-details">
                                <div class="activity-title">Paul Bernard a pointé</div>
                                <div class="activity-meta">
                                    <span class="activity-time">9:15</span>
                                    <span class="activity-location"><i class="fas fa-map-pin"></i> Agence Nord</span>
                                </div>
                            </div>
                            <div class="activity-status status-warning">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="https://ui-avatars.com/api/?name=Sophie+Leroy&background=10B981&color=fff" alt="Sophie">
                            </div>
                            <div class="activity-details">
                                <div class="activity-title">Sophie Leroy a pointé</div>
                                <div class="activity-meta">
                                    <span class="activity-time">7:55</span>
                                    <span class="activity-location"><i class="fas fa-map-pin"></i> Bureau principal</span>
                                </div>
                            </div>
                            <div class="activity-status status-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="https://ui-avatars.com/api/?name=Luc+Moreau&background=3B82F6&color=fff" alt="Luc">
                            </div>
                            <div class="activity-details">
                                <div class="activity-title">Luc Moreau a pointé</div>
                                <div class="activity-meta">
                                    <span class="activity-time">8:30</span>
                                    <span class="activity-location"><i class="fas fa-map-pin"></i> Site client B</span>
                                </div>
                            </div>
                            <div class="activity-status status-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alertes -->
            <div class="card alerts-card">
                <div class="card-header">
                    <h2><i class="fas fa-bell"></i> Alertes</h2>
                    <span class="alert-count">3</span>
                </div>
                <div class="card-body">
                    <div class="alerts-list">
                        <div class="alert-item alert-danger">
                            <div class="alert-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title">Paul Bernard hors zone autorisée</div>
                                <div class="alert-time">10:30 - Il y a 2h</div>
                                <div class="alert-location">Position: 48.8566°N, 2.3522°E</div>
                            </div>
                            <button class="btn-alert-action">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="alert-item alert-warning">
                            <div class="alert-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title">Lucie Petit - Pas de pointage</div>
                                <div class="alert-time">Aujourd'hui</div>
                                <div class="alert-location">Dernier pointage: Hier 17:45</div>
                            </div>
                            <button class="btn-alert-action">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="alert-item alert-info">
                            <div class="alert-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title">Nouveau congé demandé</div>
                                <div class="alert-time">Il y a 1h</div>
                                <div class="alert-location">Emma Dubois - 3 jours (12-14 Nov)</div>
                            </div>
                            <button class="btn-alert-action">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    <button class="btn-view-all">Voir toutes les alertes</button>
                </div>
            </div>
        </div>

        <!-- Graphique hebdomadaire -->
        <div class="card chart-card">
            <div class="card-header">
                <h2><i class="fas fa-chart-bar"></i> Heures travaillées - Cette semaine</h2>
                <div class="chart-filters">
                    <select class="filter-select">
                        <option>Cette semaine</option>
                        <option>Semaine dernière</option>
                        <option>Ce mois</option>
                        <option>Mois dernier</option>
                    </select>
                    <select class="filter-select">
                        <option>Toute l'équipe</option>
                        <option>Équipe A</option>
                        <option>Équipe B</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="weeklyChart"></canvas>
                </div>
                <div class="chart-legend-horizontal">
                    <div class="legend-item">
                        <span class="legend-color" style="background: #3B82F6;"></span>
                        <span>Heures planifiées</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background: #10B981;"></span>
                        <span>Heures réalisées</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background: #F59E0B;"></span>
                        <span>Heures supplémentaires</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bottom Navigation (mobile) -->
    <nav class="bottom-nav">
        <a href="#" class="bottom-nav-item active">
            <i class="fas fa-chart-line"></i>
            <span>Tableau de bord</span>
        </a>
        <a href="#" class="bottom-nav-item">
            <i class="fas fa-users"></i>
            <span>Équipe</span>
        </a>
        <a href="#" class="bottom-nav-item">
            <i class="fas fa-map-marked-alt"></i>
            <span>Carte</span>
        </a>
        <a href="#" class="bottom-nav-item">
            <i class="fas fa-calendar-alt"></i>
            <span>Planning</span>
        </a>
        <a href="#" class="bottom-nav-item">
            <i class="fas fa-cog"></i>
            <span>Plus</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
