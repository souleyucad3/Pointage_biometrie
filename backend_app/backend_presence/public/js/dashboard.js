// ==========================================
// DASHBOARD MANAGER - INTERACTIONS
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    initUserMenu();
    initSidebar();
    initSearch();
    initNotifications();
    initChart();
    initRealTimeUpdates();
    initResponsive();
});

// ==========================================
// USER MENU DROPDOWN
// ==========================================
function initUserMenu() {
    const userMenu = document.querySelector('.user-menu');
    
    if (userMenu) {
        userMenu.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            userMenu.classList.remove('active');
        });
    }
}

// ==========================================
// SIDEBAR NAVIGATION
// ==========================================
function initSidebar() {
    const sidebarLinks = document.querySelectorAll('.sidebar-nav .nav-item');
    const bottomNavLinks = document.querySelectorAll('.bottom-nav-item');
    
    // Desktop sidebar
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.classList.contains('logout')) return;
            
            e.preventDefault();
            sidebarLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Mobile bottom nav
    bottomNavLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            bottomNavLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
}

// ==========================================
// SEARCH FUNCTIONALITY
// ==========================================
function initSearch() {
    const searchInput = document.querySelector('.search-box input');
    let searchTimeout;
    
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, 300);
            }
        });
    }
}

function performSearch(query) {
    console.log('Recherche:', query);
    // Implémenter la logique de recherche ici
    // Appeler l'API pour rechercher employés, rapports, etc.
}

// ==========================================
// NOTIFICATIONS
// ==========================================
function initNotifications() {
    const notificationIcon = document.querySelector('.notifications');
    
    if (notificationIcon) {
        notificationIcon.addEventListener('click', function() {
            showNotificationsPanel();
        });
    }
}

function showNotificationsPanel() {
    console.log('Afficher le panneau de notifications');
    // Implémenter l'affichage du panneau de notifications
}

function updateNotificationBadge(count) {
    const badge = document.querySelector('.notifications .badge');
    if (badge) {
        badge.textContent = count;
        if (count > 0) {
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
}

// ==========================================
// CHART INITIALIZATION
// ==========================================
function initChart() {
    const ctx = document.getElementById('weeklyChart');
    
    if (ctx && typeof Chart !== 'undefined') {
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'],
                datasets: [
                    {
                        label: 'Heures planifiées',
                        data: [40, 38, 42, 40, 39, 0, 0],
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Heures réalisées',
                        data: [38, 40, 41, 39, 37, 0, 0],
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Heures supplémentaires',
                        data: [2, 3, 1, 2, 4, 0, 0],
                        borderColor: '#F59E0B',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1F2937',
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: {
                            size: 14,
                            weight: '600'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + 'h';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#F3F4F6',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return value + 'h';
                            },
                            font: {
                                size: 12
                            },
                            color: '#6B7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            },
                            color: '#6B7280'
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
        
        // Update chart on filter change
        const filterSelects = document.querySelectorAll('.chart-filters .filter-select');
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                updateChartData(chart, this.value);
            });
        });
    }
}

function updateChartData(chart, filter) {
    console.log('Mise à jour du graphique avec filtre:', filter);
    // Implémenter la logique de mise à jour des données
    // Appeler l'API pour récupérer les nouvelles données
}

// ==========================================
// REAL-TIME UPDATES
// ==========================================
function initRealTimeUpdates() {
    // Simuler des mises à jour en temps réel
    setInterval(() => {
        updateKPIs();
        updateActivityFeed();
        updateAlerts();
    }, 30000); // Toutes les 30 secondes
    
    // Initial update
    addFadeInAnimation();
}

function updateKPIs() {
    // Simuler la mise à jour des KPIs
    const kpiValues = document.querySelectorAll('.kpi-value');
    kpiValues.forEach(kpi => {
        // Animation de mise à jour
        kpi.style.transform = 'scale(1.05)';
        setTimeout(() => {
            kpi.style.transform = 'scale(1)';
        }, 200);
    });
}

function updateActivityFeed() {
    console.log('Mise à jour du flux d\'activité');
    // Implémenter la récupération des nouvelles activités
    // Ajouter les nouvelles activités en haut de la liste
}

function updateAlerts() {
    console.log('Mise à jour des alertes');
    // Implémenter la récupération des nouvelles alertes
}

function addNewActivity(activity) {
    const activityList = document.querySelector('.activity-list');
    if (!activityList) return;
    
    const activityItem = createActivityElement(activity);
    activityList.insertBefore(activityItem, activityList.firstChild);
    activityItem.classList.add('fade-in');
    
    // Limiter le nombre d'activités affichées
    const items = activityList.querySelectorAll('.activity-item');
    if (items.length > 10) {
        items[items.length - 1].remove();
    }
}

function createActivityElement(activity) {
    const div = document.createElement('div');
    div.className = 'activity-item';
    div.innerHTML = `
        <div class="activity-avatar">
            <img src="${activity.avatar}" alt="${activity.name}">
        </div>
        <div class="activity-details">
            <div class="activity-title">${activity.title}</div>
            <div class="activity-meta">
                <span class="activity-time">${activity.time}</span>
                <span class="activity-location"><i class="fas fa-map-pin"></i> ${activity.location}</span>
            </div>
        </div>
        <div class="activity-status status-${activity.status}">
            <i class="fas fa-${activity.icon}"></i>
        </div>
    `;
    return div;
}

// ==========================================
// RESPONSIVE BEHAVIOR
// ==========================================
function initResponsive() {
    handleResponsiveLayout();
    window.addEventListener('resize', debounce(handleResponsiveLayout, 250));
}

function handleResponsiveLayout() {
    const width = window.innerWidth;
    const sidebar = document.querySelector('.sidebar');
    
    if (width <= 768) {
        // Mobile: close sidebar by default
        if (sidebar) {
            sidebar.classList.remove('active');
        }
    } else {
        // Desktop: ensure sidebar is visible
        if (sidebar) {
            sidebar.classList.remove('active');
        }
    }
}

// ==========================================
// KPI BOX INTERACTIONS
// ==========================================
document.querySelectorAll('.kpi-box').forEach(box => {
    box.addEventListener('click', function() {
        const label = this.querySelector('.kpi-label').textContent;
        showKPIDetails(label);
    });
});

function showKPIDetails(kpiType) {
    console.log('Afficher les détails pour:', kpiType);
    // Implémenter l'affichage des détails du KPI
    // Peut ouvrir une modale ou rediriger vers une page dédiée
}

// ==========================================
// ALERT ACTIONS
// ==========================================
document.querySelectorAll('.btn-alert-action').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        const alertItem = this.closest('.alert-item');
        showAlertDetails(alertItem);
    });
});

function showAlertDetails(alertItem) {
    console.log('Afficher les détails de l\'alerte');
    // Implémenter l'affichage des détails de l'alerte
}

// ==========================================
// MAP INTERACTIONS
// ==========================================
const mapRefreshBtn = document.querySelector('.map-card .fa-sync-alt');
const mapExpandBtn = document.querySelector('.map-card .fa-expand');

if (mapRefreshBtn) {
    mapRefreshBtn.parentElement.addEventListener('click', function() {
        this.querySelector('i').classList.add('fa-spin');
        refreshMap();
        setTimeout(() => {
            this.querySelector('i').classList.remove('fa-spin');
        }, 1000);
    });
}

if (mapExpandBtn) {
    mapExpandBtn.parentElement.addEventListener('click', function() {
        toggleMapFullscreen();
    });
}

function refreshMap() {
    console.log('Actualiser la carte');
    // Implémenter le rafraîchissement de la carte
}

function toggleMapFullscreen() {
    console.log('Basculer le mode plein écran de la carte');
    // Implémenter le mode plein écran
}

// ==========================================
// UTILITY FUNCTIONS
// ==========================================
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function addFadeInAnimation() {
    const cards = document.querySelectorAll('.card, .kpi-box');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in');
        }, index * 50);
    });
}

// ==========================================
// ERROR HANDLING
// ==========================================
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.message);
});

// ==========================================
// EXPORT FOR TESTING
// ==========================================
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        initUserMenu,
        initSidebar,
        initSearch,
        initNotifications,
        initChart,
        updateKPIs,
        updateActivityFeed
    };
}
