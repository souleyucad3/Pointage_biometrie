# 🎨 Personnalisation du Dashboard - Exemples de code

## 1. Changer les couleurs du thème

### Modifier les variables CSS principales
```css
/* Dans public/css/dashboard.css */
:root {
    /* Thème Violet & Rose */
    --primary: #8B5CF6;    /* Violet */
    --success: #EC4899;    /* Rose */
    --warning: #F59E0B;    /* Orange (inchangé) */
    --danger: #EF4444;     /* Rouge (inchangé) */
}

/* OU Thème Vert & Turquoise */
:root {
    --primary: #059669;    /* Vert émeraude */
    --success: #10B981;    /* Vert (inchangé) */
    --warning: #14B8A6;    /* Turquoise */
    --danger: #DC2626;     /* Rouge foncé */
}

/* OU Thème Sombre (Dark Mode) */
:root {
    --primary: #60A5FA;
    --gray-50: #18181B;
    --gray-100: #27272A;
    --gray-900: #F4F4F5;
    --white: #09090B;
}
```

---

## 2. Ajouter un nouveau KPI

### Dans le Controller
```php
// app/Http/Controllers/DashboardController.php

private function getKPIs()
{
    return [
        'present' => [...],
        'absent' => [...],
        'late' => [...],
        
        // NOUVEAU KPI : Heures supplémentaires
        'overtime' => [
            'value' => 24,
            'trend' => '+8',
            'trendType' => 'warning',
            'label' => 'heures sup.'
        ],
        
        // NOUVEAU KPI : Congés en attente
        'pending_leaves' => [
            'value' => 5,
            'trend' => '+2',
            'trendType' => 'neutral',
            'label' => 'demandes'
        ]
    ];
}
```

### Dans la vue
```html
<!-- resources/views/dashboard/manager.blade.php -->

<!-- Après les 3 KPI existants, ajouter : -->
<div class="kpi-box kpi-warning">
    <div class="kpi-icon">
        <i class="fas fa-business-time"></i>
    </div>
    <div class="kpi-content">
        <div class="kpi-value">24</div>
        <div class="kpi-label">Heures sup.</div>
        <div class="kpi-trend warning">
            <i class="fas fa-arrow-up"></i> +8 vs hier
        </div>
    </div>
</div>
```

### Adapter le grid CSS
```css
/* public/css/dashboard.css */

.kpi-grid {
    grid-template-columns: repeat(4, 1fr); /* 3 → 4 colonnes */
}

/* Responsive : 2x2 sur tablette */
@media (max-width: 1024px) {
    .kpi-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
```

---

## 3. Personnaliser les couleurs KPI

### Créer de nouvelles variantes
```css
/* public/css/dashboard.css */

/* KPI Info (bleu) */
.kpi-info .kpi-icon {
    background: linear-gradient(135deg, #3B82F6, #2563EB);
}

/* KPI Purple */
.kpi-purple .kpi-icon {
    background: linear-gradient(135deg, #8B5CF6, #7C3AED);
}

/* KPI Cyan */
.kpi-cyan .kpi-icon {
    background: linear-gradient(135deg, #06B6D4, #0891B2);
}
```

### Utiliser dans le HTML
```html
<div class="kpi-box kpi-info">
    <!-- ... -->
</div>

<div class="kpi-box kpi-purple">
    <!-- ... -->
</div>
```

---

## 4. Ajouter une nouvelle section au dashboard

### Section "Statistiques rapides"
```html
<!-- Après le graphique hebdomadaire -->
<div class="card stats-card">
    <div class="card-header">
        <h2><i class="fas fa-chart-pie"></i> Statistiques rapides</h2>
    </div>
    <div class="card-body">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">95%</div>
                <div class="stat-label">Taux de présence</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">3.2h</div>
                <div class="stat-label">Temps moyen arrivée</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">42h</div>
                <div class="stat-label">Moy. heures/semaine</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">12</div>
                <div class="stat-label">Congés ce mois</div>
            </div>
        </div>
    </div>
</div>
```

### Style de la section
```css
/* public/css/dashboard.css */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}

.stat-item {
    text-align: center;
    padding: 20px;
    background: var(--gray-50);
    border-radius: 8px;
    transition: var(--transition);
}

.stat-item:hover {
    background: var(--gray-100);
    transform: translateY(-2px);
}

.stat-value {
    font-size: 36px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 8px;
}

.stat-label {
    font-size: 14px;
    color: var(--gray-600);
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
```

---

## 5. Modifier le menu sidebar

### Ajouter des sous-menus
```html
<!-- resources/views/dashboard/manager.blade.php -->

<nav class="sidebar-nav">
    <a href="#" class="nav-item active">
        <i class="fas fa-chart-line"></i>
        <span>Tableau de bord</span>
    </a>
    
    <!-- Menu avec sous-menu -->
    <div class="nav-group">
        <a href="#" class="nav-item has-submenu">
            <i class="fas fa-users"></i>
            <span>Équipe</span>
            <i class="fas fa-chevron-down"></i>
        </a>
        <div class="submenu">
            <a href="#" class="submenu-item">
                <span>Tous les employés</span>
            </a>
            <a href="#" class="submenu-item">
                <span>Par département</span>
            </a>
            <a href="#" class="submenu-item">
                <span>Ajouter employé</span>
            </a>
        </div>
    </div>
    
    <!-- ... autres items -->
</nav>
```

### Style des sous-menus
```css
/* public/css/dashboard.css */

.nav-group {
    position: relative;
}

.nav-item.has-submenu {
    display: flex;
    justify-content: space-between;
}

.submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    padding-left: 36px;
}

.nav-group.active .submenu {
    max-height: 200px;
}

.submenu-item {
    display: block;
    padding: 8px 16px;
    font-size: 13px;
    color: var(--gray-600);
    border-radius: 6px;
    margin: 2px 0;
    transition: var(--transition);
}

.submenu-item:hover {
    background: var(--gray-50);
    color: var(--primary);
}
```

### JavaScript pour toggle
```javascript
// public/js/dashboard.js

// Ajouter après initSidebar()
document.querySelectorAll('.nav-item.has-submenu').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const group = this.closest('.nav-group');
        group.classList.toggle('active');
    });
});
```

---

## 6. Personnaliser le graphique

### Changer le type de graphique (Bar chart)
```javascript
// public/js/dashboard.js

const chart = new Chart(ctx, {
    type: 'bar', // 'line' → 'bar'
    data: {
        // ... même structure
    },
    options: {
        // Options spécifiques bar chart
        scales: {
            y: {
                beginAtZero: true,
                stacked: false // ou true pour stacked bar
            },
            x: {
                stacked: false
            }
        }
    }
});
```

### Ajouter plus de datasets
```javascript
datasets: [
    // Datasets existants...
    {
        label: 'Pauses',
        data: [1.5, 1.2, 1.8, 1.5, 2.0, 0, 0],
        borderColor: '#8B5CF6',
        backgroundColor: 'rgba(139, 92, 246, 0.1)',
        tension: 0.4
    }
]
```

### Graphique Doughnut (camembert)
```javascript
const chart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Présents', 'Absents', 'Congés', 'Arrêt maladie'],
        datasets: [{
            data: [45, 3, 2, 1],
            backgroundColor: [
                '#10B981',
                '#EF4444',
                '#F59E0B',
                '#6B7280'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
```

---

## 7. Ajouter des filtres de date

### HTML
```html
<div class="date-filters">
    <input type="date" id="date-start" class="date-input">
    <span>à</span>
    <input type="date" id="date-end" class="date-input">
    <button class="btn-primary">Filtrer</button>
</div>
```

### CSS
```css
.date-filters {
    display: flex;
    align-items: center;
    gap: 12px;
}

.date-input {
    padding: 8px 12px;
    border: 1px solid var(--gray-200);
    border-radius: 6px;
    font-size: 14px;
}

.btn-primary {
    padding: 8px 16px;
    background: var(--primary);
    color: white;
    border-radius: 6px;
    font-weight: 500;
    transition: var(--transition);
}

.btn-primary:hover {
    background: var(--primary-hover);
}
```

---

## 8. Intégrer une vraie carte (Leaflet)

### Installation
```bash
npm install leaflet
```

### HTML
```html
<div id="map" style="height: 400px;"></div>
```

### JavaScript
```javascript
// Après Chart.js dans dashboard.js

// Initialiser Leaflet
const map = L.map('map').setView([48.8566, 2.3522], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Ajouter des marqueurs
const employees = [
    { name: 'Jean', lat: 48.8566, lng: 2.3522, status: 'active' },
    { name: 'Marie', lat: 48.8606, lng: 2.3376, status: 'active' },
    { name: 'Paul', lat: 48.8738, lng: 2.2950, status: 'alert' }
];

employees.forEach(emp => {
    const color = emp.status === 'active' ? 'green' : 'red';
    const marker = L.circleMarker([emp.lat, emp.lng], {
        color: color,
        fillColor: color,
        fillOpacity: 0.7,
        radius: 8
    }).addTo(map);
    
    marker.bindPopup(`<b>${emp.name}</b><br>Status: ${emp.status}`);
});
```

---

## 9. Ajouter des notifications toast

### HTML
```html
<div id="toast-container"></div>
```

### CSS
```css
#toast-container {
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 10000;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.toast {
    background: white;
    padding: 16px 20px;
    border-radius: 8px;
    box-shadow: var(--shadow-xl);
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 300px;
    animation: slideIn 0.3s ease;
}

.toast.success { border-left: 4px solid var(--success); }
.toast.warning { border-left: 4px solid var(--warning); }
.toast.error { border-left: 4px solid var(--danger); }

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
```

### JavaScript
```javascript
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'warning' ? 'exclamation-triangle' : 
                 'times-circle';
    
    toast.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Utilisation
showToast('Employé ajouté avec succès', 'success');
showToast('Attention : retard détecté', 'warning');
showToast('Erreur de connexion', 'error');
```

---

## 10. Mode sombre (Dark Mode)

### Toggle dans le header
```html
<button id="theme-toggle" class="btn-icon">
    <i class="fas fa-moon"></i>
</button>
```

### CSS
```css
/* Variables dark mode */
body.dark-mode {
    --gray-50: #18181B;
    --gray-100: #27272A;
    --gray-200: #3F3F46;
    --gray-300: #52525B;
    --gray-700: #D4D4D8;
    --gray-800: #E4E4E7;
    --gray-900: #F4F4F5;
    --white: #09090B;
    
    background: #18181B;
}

body.dark-mode .card,
body.dark-mode .header,
body.dark-mode .sidebar {
    background: #27272A;
}
```

### JavaScript
```javascript
// Toggle dark mode
document.getElementById('theme-toggle').addEventListener('click', function() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    
    // Sauvegarder la préférence
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    
    // Changer l'icône
    this.querySelector('i').className = isDark ? 'fas fa-sun' : 'fas fa-moon';
});

// Charger la préférence au démarrage
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
}
```

---

## 📚 Ressources utiles

### Icônes supplémentaires
- Font Awesome : https://fontawesome.com/icons
- Heroicons : https://heroicons.com
- Feather Icons : https://feathericons.com

### Chart.js
- Documentation : https://www.chartjs.org/docs/latest/
- Exemples : https://www.chartjs.org/samples/latest/

### Leaflet
- Documentation : https://leafletjs.com/reference.html
- Tutoriel : https://leafletjs.com/examples.html

### Laravel
- Blade : https://laravel.com/docs/blade
- Eloquent : https://laravel.com/docs/eloquent
- Broadcasting : https://laravel.com/docs/broadcasting

---

**Amusez-vous à personnaliser votre dashboard ! 🎨**
