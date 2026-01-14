<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord manager
     */
    public function manager()
    {
        $data = [
            'kpis' => $this->getKPIs(),
            'activities' => $this->getRecentActivities(),
            'alerts' => $this->getActiveAlerts(),
            'chartData' => $this->getChartData(),
            'user' => Auth::user()
        ];
        
        return view('dashboard.manager', $data);
    }
    
    /**
     * Récupérer les KPIs
     */
    private function getKPIs()
    {
        // TODO: Implémenter la logique réelle avec la base de données
        return [
            'present' => [
                'value' => 45,
                'trend' => '+5',
                'trendType' => 'positive',
                'label' => 'vs hier'
            ],
            'absent' => [
                'value' => 3,
                'trend' => '0',
                'trendType' => 'neutral',
                'label' => 'Stable'
            ],
            'late' => [
                'value' => 2,
                'trend' => '-2',
                'trendType' => 'positive',
                'label' => 'vs hier'
            ]
        ];
    }
    
    /**
     * Récupérer les activités récentes
     */
    private function getRecentActivities()
    {
        // TODO: Implémenter la logique réelle avec la base de données
        return [
            [
                'id' => 1,
                'user_name' => 'Jean Dupont',
                'action' => 'a pointé',
                'time' => '8:05',
                'location' => 'Bureau principal',
                'status' => 'success',
                'icon' => 'check-circle',
                'avatar' => 'https://ui-avatars.com/api/?name=Jean+Dupont&background=10B981&color=fff'
            ],
            [
                'id' => 2,
                'user_name' => 'Marie Martin',
                'action' => 'Départ',
                'time' => '17:00',
                'location' => 'Site client A',
                'status' => 'info',
                'icon' => 'sign-out-alt',
                'avatar' => 'https://ui-avatars.com/api/?name=Marie+Martin&background=3B82F6&color=fff'
            ],
            [
                'id' => 3,
                'user_name' => 'Paul Bernard',
                'action' => 'a pointé',
                'time' => '9:15',
                'location' => 'Agence Nord',
                'status' => 'warning',
                'icon' => 'exclamation-circle',
                'avatar' => 'https://ui-avatars.com/api/?name=Paul+Bernard&background=F59E0B&color=fff'
            ]
        ];
    }
    
    /**
     * Récupérer les alertes actives
     */
    private function getActiveAlerts()
    {
        // TODO: Implémenter la logique réelle avec la base de données
        return [
            [
                'id' => 1,
                'type' => 'danger',
                'icon' => 'map-marker-alt',
                'title' => 'Paul Bernard hors zone autorisée',
                'time' => '10:30 - Il y a 2h',
                'details' => 'Position: 48.8566°N, 2.3522°E',
                'priority' => 'high'
            ],
            [
                'id' => 2,
                'type' => 'warning',
                'icon' => 'clock',
                'title' => 'Lucie Petit - Pas de pointage',
                'time' => 'Aujourd\'hui',
                'details' => 'Dernier pointage: Hier 17:45',
                'priority' => 'medium'
            ],
            [
                'id' => 3,
                'type' => 'info',
                'icon' => 'info-circle',
                'title' => 'Nouveau congé demandé',
                'time' => 'Il y a 1h',
                'details' => 'Emma Dubois - 3 jours (12-14 Nov)',
                'priority' => 'low'
            ]
        ];
    }
    
    /**
     * Récupérer les données pour le graphique
     */
    private function getChartData()
    {
        // TODO: Implémenter la logique réelle avec la base de données
        return [
            'labels' => ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'],
            'planned' => [40, 38, 42, 40, 39, 0, 0],
            'actual' => [38, 40, 41, 39, 37, 0, 0],
            'overtime' => [2, 3, 1, 2, 4, 0, 0]
        ];
    }
    
    /**
     * API: Récupérer les KPIs en JSON
     */
    public function getKPIsJson()
    {
        return response()->json([
            'success' => true,
            'data' => $this->getKPIs()
        ]);
    }
    
    /**
     * API: Récupérer les activités en JSON
     */
    public function getActivitiesJson()
    {
        return response()->json([
            'success' => true,
            'data' => $this->getRecentActivities()
        ]);
    }
    
    /**
     * API: Récupérer les alertes en JSON
     */
    public function getAlertsJson()
    {
        return response()->json([
            'success' => true,
            'data' => $this->getActiveAlerts()
        ]);
    }
    
    /**
     * API: Récupérer les données du graphique en JSON
     */
    public function getChartDataJson(Request $request)
    {
        $period = $request->input('period', 'week');
        $team = $request->input('team', 'all');
        
        // TODO: Filtrer les données selon les paramètres
        
        return response()->json([
            'success' => true,
            'data' => $this->getChartData()
        ]);
    }
}
