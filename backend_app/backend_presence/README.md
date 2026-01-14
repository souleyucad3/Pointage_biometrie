# 📅 Backend Presence - Système de gestion de présence

Application Laravel pour la gestion de présence et le suivi des employés en temps réel.

![Laravel](https://img.shields.io/badge/Laravel-11.x-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![License](https://img.shields.io/badge/License-MIT-green)

## 🎯 Fonctionnalités

### ✅ Dashboard Manager (100% fonctionnel)
- **Interface web moderne** type SaaS (Notion, Linear, Stripe)
- **3 KPI boxes** : Présents, Absents, Retards avec tendances
- **Carte temps réel** avec positions des employés (placeholder)
- **Flux d'activités** des derniers pointages
- **Système d'alertes** par priorité (danger, warning, info)
- **Graphique hebdomadaire** interactif avec Chart.js
- **Responsive design** : Desktop, Tablette, Mobile
- **APIs REST** JSON prêtes à l'emploi

### 🔜 Prochainement
- Authentification multi-rôles (Manager, Employé)
- Base de données complète
- Géolocalisation temps réel
- Notifications push
- Export PDF/Excel
- Mode sombre

## 🚀 Installation

### Prérequis
- PHP 8.2 ou supérieur
- Composer
- Node.js & npm
- MySQL/PostgreSQL

### Installation rapide

```bash
# 1. Cloner le projet
git clone https://github.com/votre-repo/backend_presence.git
cd backend_presence

# 2. Installer les dépendances
composer install
npm install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Base de données (à venir)
# php artisan migrate --seed

# 5. Démarrer le serveur
php artisan serve
```

### Accéder au dashboard
```
http://localhost:8000/dashboard/manager
```

## 📁 Structure du projet

```
backend_presence/
├── app/
│   └── Http/Controllers/
│       └── DashboardController.php    # Controller principal
├── public/
│   ├── css/
│   │   └── dashboard.css              # Styles (1091 lignes)
│   ├── js/
│   │   └── dashboard.js               # Interactions (383 lignes)
│   └── demo.html                      # Démo standalone
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php              # Template de base
│   └── dashboard/
│       └── manager.blade.php          # Vue principale (408 lignes)
├── routes/
│   └── web.php                        # Routes définies
├── DASHBOARD_README.md                # Documentation complète
├── QUICK_START.md                     # Guide démarrage rapide
├── CUSTOMIZATION.md                   # Guide personnalisation
├── SUMMARY.md                         # Récapitulatif
└── DASHBOARD.txt                      # Aperçu visuel
```

## 🎨 Design System

### Palette de couleurs
```css
--primary: #3B82F6    /* Bleu */
--success: #10B981    /* Vert */
--warning: #F59E0B    /* Orange */
--danger: #EF4444     /* Rouge */
```

### Composants UI
- **Header** : Logo, Recherche, Notifications, Menu utilisateur
- **Sidebar** : Navigation 7 items + déconnexion
- **KPI Boxes** : 3 cartes avec animations
- **Carte** : Temps réel avec légende
- **Activités** : 5 derniers pointages
- **Alertes** : 3 types avec actions
- **Graphique** : Chart.js avec filtres

### Responsive
- **Desktop** (1920x1080) : Layout complet 3 colonnes
- **Tablette** (768px) : 2 colonnes, sidebar escamotable
- **Mobile** (375px) : 1 colonne, bottom navigation

## 🔌 API Endpoints

```bash
# Dashboard
GET  /dashboard/manager

# APIs JSON
GET  /dashboard/api/kpis
GET  /dashboard/api/activities
GET  /dashboard/api/alerts
GET  /dashboard/api/chart-data?period=week&team=all
```

### Exemple de réponse
```json
{
  "success": true,
  "data": {
    "present": {
      "value": 45,
      "trend": "+5",
      "trendType": "positive"
    }
  }
}
```

## 📚 Documentation

### Guides disponibles
- **[DASHBOARD_README.md](DASHBOARD_README.md)** - Documentation complète du dashboard
- **[QUICK_START.md](QUICK_START.md)** - Guide de démarrage rapide avec tests
- **[CUSTOMIZATION.md](CUSTOMIZATION.md)** - 10 exemples de personnalisation
- **[SUMMARY.md](SUMMARY.md)** - Récapitulatif et statistiques
- **[DASHBOARD.txt](DASHBOARD.txt)** - Aperçu visuel ASCII

### Démarrage rapide
```bash
# Méthode 1 : Laravel
php artisan serve
# → http://localhost:8000/dashboard/manager

# Méthode 2 : Démo standalone
# Ouvrir public/demo.html dans le navigateur
```

## 🧪 Tests

### Test manuel
```bash
# 1. Ouvrir le dashboard
http://localhost:8000/dashboard/manager

# 2. Tester le responsive (F12 > Responsive Design)
# - Desktop (1920px)
# - Tablet (768px)
# - Mobile (375px)

# 3. Tester les APIs
curl http://localhost:8000/dashboard/api/kpis
```

### Console JavaScript
```javascript
// Activer les logs de debug
const DEBUG = true;
```

## 🎨 Personnalisation

### Changer les couleurs
```css
/* public/css/dashboard.css */
:root {
    --primary: #8B5CF6;    /* Nouveau bleu → Violet */
    --success: #EC4899;    /* Nouveau vert → Rose */
}
```

### Ajouter un KPI
```php
// app/Http/Controllers/DashboardController.php
'overtime' => [
    'value' => 24,
    'trend' => '+8',
    'trendType' => 'warning',
    'label' => 'heures sup.'
]
```

Voir [CUSTOMIZATION.md](CUSTOMIZATION.md) pour plus d'exemples.

## 🛠️ Technologies

- **Backend** : Laravel 11.x, PHP 8.2+
- **Frontend** : Blade, CSS3 (Variables, Flexbox, Grid)
- **JavaScript** : Vanilla ES6, Chart.js 4.x
- **Icons** : Font Awesome 6.4.0
- **Responsive** : Mobile-first approach

## 📊 Statistiques

- **Lignes de code** : ~2,800 lignes
- **Documentation** : ~1,700 lignes
- **Fichiers créés** : 10 fichiers
- **Composants UI** : 14 composants
- **Routes** : 5 endpoints
- **Temps de dev** : ~2 heures

## 🗺️ Roadmap

### Phase 1 : Base de données ⏳
- [ ] Migrations (attendances, alerts, activities)
- [ ] Modèles Eloquent
- [ ] Seeders avec données de test

### Phase 2 : Authentification ⏳
- [ ] Laravel Breeze
- [ ] Gestion des rôles
- [ ] Permissions

### Phase 3 : Temps réel ⏳
- [ ] Laravel Echo + Pusher
- [ ] WebSocket
- [ ] Notifications push

### Phase 4 : Carte interactive ⏳
- [ ] Leaflet.js
- [ ] Géolocalisation
- [ ] Marqueurs temps réel

### Phase 5 : Exports ⏳
- [ ] PDF (DomPDF)
- [ ] Excel (Maatwebsite)
- [ ] Rapports personnalisés

## 👨‍💻 Développement

### Environnement de développement
```bash
# Lancer le serveur
php artisan serve

# Watch des assets (si configuré)
npm run dev

# Logs Laravel
tail -f storage/logs/laravel.log
```

### Debug
```bash
# Vider le cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear

# Lister les routes
php artisan route:list
```

## 📝 License

Ce projet est sous licence MIT.

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :
1. Fork le projet
2. Créer une branche feature
3. Commit vos changements
4. Push vers la branche
5. Ouvrir une Pull Request

## 📧 Support

Pour toute question ou problème :
- Consulter la documentation dans les fichiers MD
- Vérifier les logs : `storage/logs/laravel.log`
- Console navigateur (F12) pour les erreurs frontend

---

**Développé avec ❤️ pour une meilleure gestion de présence**

*Dernière mise à jour : 15 novembre 2025*
