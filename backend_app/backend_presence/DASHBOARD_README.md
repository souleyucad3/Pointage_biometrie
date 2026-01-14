# 📊 Dashboard Manager - Documentation

## Vue d'ensemble

Interface web moderne pour la gestion de présence des équipes. Conçue avec un design SaaS inspiré de Notion, Linear et Stripe.

## 🎨 Design System

### Palette de couleurs
- **Principal (Bleu)** : `#3B82F6`
- **Succès (Vert)** : `#10B981`
- **Attention (Orange)** : `#F59E0B`
- **Danger (Rouge)** : `#EF4444`
- **Nuances de gris** : `#F9FAFB` à `#111827`

### Typographie
- **Titres** : 24-32px, Bold
- **Corps** : 14-16px, Regular
- **KPI chiffres** : 48px, Bold

### Espacement & Formes
- **Espacement** : 16-24px
- **Coins arrondis** : 8-12px
- **Ombres** : Subtiles à trois niveaux

## 📁 Structure des fichiers

```
resources/views/
├── layouts/
│   └── app.blade.php           # Template de base
└── dashboard/
    └── manager.blade.php        # Dashboard manager

public/
├── css/
│   └── dashboard.css            # Styles du dashboard
└── js/
    └── dashboard.js             # Interactions & logique
```

## 🖥️ Composants du Dashboard

### Header (fixe, 64px)
- Logo avec recherche globale
- Notifications avec badge count
- Menu utilisateur avec dropdown

### Sidebar (240px)
Navigation principale :
- 📊 Tableau de bord
- 👥 Équipe
- 📍 Carte temps réel
- 📅 Planning
- 📄 Rapports
- ⚙️ Paramètres
- 🔓 Déconnexion

### Zone principale (3 colonnes)

#### 1. KPI Boxes (3 cartes)
- **Présents** : Nombre d'employés présents avec tendance
- **Absents** : Nombre d'absences
- **Retards** : Nombre de retards

#### 2. Carte temps réel
- Visualisation géographique des employés
- Légende avec statuts : Actif / Inactif / Hors zone
- Actions : Actualiser / Plein écran

#### 3. Activité récente (colonne gauche)
- Flux des derniers pointages
- Avatars avec nom, heure et localisation
- Indicateurs de statut (succès, info, warning)

#### 4. Alertes (colonne droite)
- Badge avec nombre d'alertes
- Carte par alerte avec type (danger, warning, info)
- Actions disponibles sur chaque alerte

#### 5. Graphique hebdomadaire
- Courbes des heures travaillées
- Filtres : période et équipe
- 3 datasets : planifiées, réalisées, supplémentaires

## 📱 Responsive Design

### Desktop (1920x1080)
- Layout complet à 3 colonnes
- Sidebar visible
- Header avec recherche complète

### Tablette (768px)
- 2 colonnes pour les sections
- Sidebar escamotable
- Recherche masquée

### Mobile (375px)
- 1 colonne
- Bottom navigation (5 icônes)
- Sidebar devient drawer
- KPI empilés verticalement

## 🔄 Interactions JavaScript

### Fonctionnalités implémentées
1. **Menu utilisateur** : Dropdown au clic
2. **Navigation** : Gestion des états actifs
3. **Recherche** : Debounce de 300ms
4. **Notifications** : Badge dynamique
5. **Graphique** : Chart.js avec filtres
6. **Temps réel** : Mise à jour toutes les 30s
7. **Responsive** : Adaptation automatique

### API Endpoints (à implémenter)
```javascript
// Exemples d'endpoints
GET  /api/dashboard/kpis
GET  /api/dashboard/activity
GET  /api/dashboard/alerts
GET  /api/dashboard/chart-data
POST /api/search
```

## 🚀 Installation & Utilisation

### 1. Route Laravel
Ajoutez dans `routes/web.php` :
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/manager', function () {
        return view('dashboard.manager');
    })->name('dashboard.manager');
});
```

### 2. Controller (optionnel)
Créer `app/Http/Controllers/DashboardController.php` :
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function manager()
    {
        $data = [
            'kpis' => [
                'present' => 45,
                'absent' => 3,
                'late' => 2
            ],
            'activities' => $this->getRecentActivities(),
            'alerts' => $this->getActiveAlerts()
        ];
        
        return view('dashboard.manager', $data);
    }
    
    private function getRecentActivities()
    {
        // Logique pour récupérer les activités
        return [];
    }
    
    private function getActiveAlerts()
    {
        // Logique pour récupérer les alertes
        return [];
    }
}
```

### 3. Accéder au dashboard
```
http://localhost:8000/dashboard/manager
```

## 🎯 Fonctionnalités à développer

### Backend
- [ ] API REST pour les KPIs
- [ ] Websockets pour temps réel
- [ ] Système de notifications
- [ ] Gestion des alertes
- [ ] Export de rapports
- [ ] Authentification et permissions

### Frontend
- [ ] Intégration carte interactive (Leaflet, MapBox)
- [ ] Filtres avancés
- [ ] Export graphiques en PDF
- [ ] Mode sombre
- [ ] Notifications push
- [ ] Personnalisation du dashboard

## 🔧 Dépendances

### CSS
- Font Awesome 6.4.0 (icônes)
- Design system custom

### JavaScript
- Chart.js (graphiques)
- Vanilla JS (pas de framework requis)

### Laravel
- Laravel 11.x
- Blade template engine

## 📊 Performance

### Optimisations
- CSS minifié en production
- Images via CDN
- Lazy loading pour graphiques
- Debounce sur recherche
- Cache des données KPI

### Lighthouse Score (objectif)
- Performance : 90+
- Accessibility : 95+
- Best Practices : 95+
- SEO : 90+

## 🐛 Debugging

### Console JavaScript
Activer les logs :
```javascript
// Dans dashboard.js
const DEBUG = true;
if (DEBUG) console.log('...');
```

### Laravel Debug Bar
```bash
composer require barryvdh/laravel-debugbar --dev
```

## 📝 Changelog

### Version 1.0.0 (15/11/2025)
- ✅ Layout desktop complet
- ✅ Design responsive (desktop, tablet, mobile)
- ✅ KPI boxes avec animations
- ✅ Carte temps réel (placeholder)
- ✅ Flux d'activité
- ✅ Système d'alertes
- ✅ Graphique hebdomadaire
- ✅ Bottom navigation mobile
- ✅ Interactions JavaScript

## 🤝 Contribution

Pour contribuer au projet :
1. Fork le repository
2. Créer une branche feature
3. Commit les changements
4. Push vers la branche
5. Créer une Pull Request

## 📄 License

Ce projet est sous licence MIT.

---

**Développé avec ❤️ pour une meilleure gestion de présence**
