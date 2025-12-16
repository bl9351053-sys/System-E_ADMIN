<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SystemEService
{
    protected $connectionType;
    protected $config;

    public function __construct()
    {
        $this->connectionType = config('systeme.connection_type');
        $this->config = config('systeme');
    }

    /**
     * Check if System-E connection is available
     */
    public function isConnected(): bool
    {
        try {
            if ($this->connectionType === 'database') {
                return $this->checkDatabaseConnection();
            } elseif ($this->connectionType === 'api') {
                return $this->checkApiConnection();
            }
            return false;
        } catch (\Exception $e) {
            Log::error('System-E connection check failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check database connection
     */
    protected function checkDatabaseConnection(): bool
    {
        try {
            $connection = $this->config['database']['connection'];
            DB::connection($connection)->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check API connection
     */
    protected function checkApiConnection(): bool
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->get($this->config['api']['base_url'] . '/health');
            
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Sync predictions from System-E
     */
    public function syncPredictions()
    {
        if ($this->connectionType === 'database') {
            return $this->syncPredictionsFromDatabase();
        } elseif ($this->connectionType === 'api') {
            return $this->syncPredictionsFromApi();
        }
        return ['success' => false, 'message' => 'Invalid connection type'];
    }

    /**
     * Sync predictions from shared database
     */
    protected function syncPredictionsFromDatabase()
    {
        try {
            $connection = $this->config['database']['connection'];
            $table = $this->config['tables']['predictions'];
            
            $predictions = DB::connection($connection)
                ->table($table)
                ->where('created_at', '>', now()->subDays(30))
                ->get();

            $synced = 0;
            foreach ($predictions as $prediction) {
                \App\Models\DisasterPrediction::updateOrCreate(
                    ['id' => $prediction->id],
                    (array) $prediction
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} predictions from System-E"
            ];
        } catch (\Exception $e) {
            Log::error('Prediction sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync predictions from API
     */
    protected function syncPredictionsFromApi()
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->get($this->config['api']['base_url'] . '/predictions');

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'API request failed'
                ];
            }

            $predictions = $response->json('data');
            $synced = 0;

            foreach ($predictions as $prediction) {
                \App\Models\DisasterPrediction::updateOrCreate(
                    ['id' => $prediction['id']],
                    $prediction
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} predictions from System-E API"
            ];
        } catch (\Exception $e) {
            Log::error('API prediction sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'API sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync evacuation areas from System-E
     */
    public function syncEvacuationAreas()
    {
        if ($this->connectionType === 'database') {
            return $this->syncEvacuationAreasFromDatabase();
        } elseif ($this->connectionType === 'api') {
            return $this->syncEvacuationAreasFromApi();
        }
        return ['success' => false, 'message' => 'Invalid connection type'];
    }

    /**
     * Sync evacuation areas from shared database
     */
    protected function syncEvacuationAreasFromDatabase()
    {
        try {
            $connection = $this->config['database']['connection'];
            $table = $this->config['tables']['evacuation_areas'];
            
            $areas = DB::connection($connection)
                ->table($table)
                ->get();

            $synced = 0;
            foreach ($areas as $area) {
                \App\Models\EvacuationArea::updateOrCreate(
                    ['id' => $area->id],
                    (array) $area
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} evacuation areas from System-E"
            ];
        } catch (\Exception $e) {
            Log::error('Evacuation area sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync evacuation areas from API
     */
    protected function syncEvacuationAreasFromApi()
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->get($this->config['api']['base_url'] . '/evacuation-areas');

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'API request failed'
                ];
            }

            $areas = $response->json('data');
            $synced = 0;

            foreach ($areas as $area) {
                \App\Models\EvacuationArea::updateOrCreate(
                    ['id' => $area['id']],
                    $area
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} evacuation areas from System-E API"
            ];
        } catch (\Exception $e) {
            Log::error('API evacuation area sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'API sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync disaster updates from System-E
     */
    public function syncUpdates()
    {
        if ($this->connectionType === 'database') {
            return $this->syncUpdatesFromDatabase();
        } elseif ($this->connectionType === 'api') {
            return $this->syncUpdatesFromApi();
        }
        return ['success' => false, 'message' => 'Invalid connection type'];
    }

    /**
     * Sync disaster updates from shared database
     */
    protected function syncUpdatesFromDatabase()
    {
        try {
            $connection = $this->config['database']['connection'];
            $table = $this->config['tables']['updates'];

            $updates = DB::connection($connection)
                ->table($table)
                ->where('created_at', '>', now()->subDays(30))
                ->get();

            $synced = 0;
            foreach ($updates as $update) {
                \App\Models\DisasterUpdate::updateOrCreate(
                    ['id' => $update->id],
                    (array) $update
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} disaster updates from System-E"
            ];
        } catch (\Exception $e) {
            Log::error('Disaster updates sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync disaster updates from API
     */
    protected function syncUpdatesFromApi()
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->get($this->config['api']['base_url'] . '/updates');

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'API request failed'
                ];
            }

            $updates = $response->json('data');
            $synced = 0;

            foreach ($updates as $update) {
                \App\Models\DisasterUpdate::updateOrCreate(
                    ['id' => $update['id']],
                    $update
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} disaster updates from System-E API"
            ];
        } catch (\Exception $e) {
            Log::error('API disaster updates sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'API sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync emergency alerts from System-E
     */
    public function syncEmergencyAlerts()
    {
        if ($this->connectionType === 'database') {
            return $this->syncEmergencyAlertsFromDatabase();
        } elseif ($this->connectionType === 'api') {
            return $this->syncEmergencyAlertsFromApi();
        }
        return ['success' => false, 'message' => 'Invalid connection type'];
    }

    /**
     * Sync emergency alerts from shared database
     */
    protected function syncEmergencyAlertsFromDatabase()
    {
        try {
            $connection = $this->config['database']['connection'];
            $table = $this->config['tables']['emergency_alerts'];

            $alerts = DB::connection($connection)
                ->table($table)
                ->where('created_at', '>', now()->subDays(30))
                ->get();

            $synced = 0;
            foreach ($alerts as $alert) {
                \App\Models\EmergencyAlert::updateOrCreate(
                    ['id' => $alert->id],
                    (array) $alert
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} emergency alerts from System-E"
            ];
        } catch (\Exception $e) {
            Log::error('Emergency alerts sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync emergency alerts from API
     */
    protected function syncEmergencyAlertsFromApi()
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->get($this->config['api']['base_url'] . '/emergency-alerts');

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'API request failed'
                ];
            }

            $alerts = $response->json('data');
            $synced = 0;

            foreach ($alerts as $alert) {
                \App\Models\EmergencyAlert::updateOrCreate(
                    ['id' => $alert['id']],
                    $alert
                );
                $synced++;
            }

            return [
                'success' => true,
                'synced' => $synced,
                'message' => "Synced {$synced} emergency alerts from System-E API"
            ];
        } catch (\Exception $e) {
            Log::error('API emergency alerts sync failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'API sync failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync all data from System-E
     */
    public function syncAll()
    {
        $results = [
            'predictions' => $this->syncPredictions(),
            'evacuation_areas' => $this->syncEvacuationAreas(),
            'updates' => $this->syncUpdates(),
            'emergency_alerts' => $this->syncEmergencyAlerts(),
        ];

        $totalSynced = 0;
        $allSuccess = true;

        foreach ($results as $type => $result) {
            if ($result['success']) {
                $totalSynced += $result['synced'] ?? 0;
            } else {
                $allSuccess = false;
            }
        }

        return [
            'success' => $allSuccess,
            'total_synced' => $totalSynced,
            'details' => $results,
            'message' => $allSuccess
                ? "Successfully synced {$totalSynced} records from System-E"
                : "Sync completed with some errors. Check details."
        ];
    }

    /**
     * Get evacuation area recommendations from System-E
     */
    public function getRecommendations($latitude = null, $longitude = null, $predicted = 29.41)
    {
        if ($this->connectionType === 'database') {
            return $this->getRecommendationsFromDatabase($latitude, $longitude, $predicted);
        } elseif ($this->connectionType === 'api') {
            return $this->getRecommendationsFromApi($latitude, $longitude, $predicted);
        }
        return ['success' => false, 'message' => 'Invalid connection type'];
    }

    /**
     * Get recommendations from shared database
     */
    protected function getRecommendationsFromDatabase($latitude, $longitude, $predicted)
    {
        try {
            // Since PrescriptiveEngine is in System-E, we need to call it via database
            // For now, we'll implement a simplified version or call via stored procedure
            // This is a placeholder - in a real implementation, you might need to:
            // 1. Create a stored procedure in System-E database
            // 2. Call it from here
            // 3. Or use a job queue to process in System-E

            $connection = $this->config['database']['connection'];

            // Get evacuation areas and predictions from System-E database
            $areas = DB::connection($connection)
                ->table('evacuation_areas')
                ->where('status', '!=', 'closed')
                ->get();

            $predictions = DB::connection($connection)
                ->table('disaster_predictions')
                ->orderBy('risk_level', 'desc')
                ->get();

            // Simple recommendation logic (simplified version of PrescriptiveEngine)
            $recommended = null;
            $highestScore = -1;

            foreach ($areas as $area) {
                $score = 0;

                // Distance score
                if ($latitude && $longitude) {
                    $distance = $this->calculateDistance($latitude, $longitude, $area->latitude, $area->longitude);
                    $score += $distance <= 5 ? 10 : ($distance <= 10 ? 7 : 3);
                } else {
                    $score += 7;
                }

                // Capacity score
                $remaining = $area->capacity - $area->current_occupancy;
                $score += $remaining >= 50 ? 10 : ($remaining >= 20 ? 7 : 5);

                // Risk score (simplified)
                $riskScore = 5; // Default
                foreach ($predictions as $prediction) {
                    if ($prediction->latitude && $prediction->longitude) {
                        $predDistance = $this->calculateDistance($area->latitude, $area->longitude, $prediction->latitude, $prediction->longitude);
                        if ($predDistance <= 10) {
                            $riskScore = max($riskScore, $prediction->risk_level);
                        }
                    }
                }
                $score += (10 - $riskScore);

                if ($score > $highestScore) {
                    $highestScore = $score;
                    $recommended = $area;
                }
            }

            return [
                'success' => true,
                'recommended_area' => $recommended,
                'message' => 'Recommendations retrieved from System-E database'
            ];

        } catch (\Exception $e) {
            Log::error('Recommendation retrieval failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to get recommendations: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get recommendations from API
     */
    protected function getRecommendationsFromApi($latitude, $longitude, $predicted)
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->get($this->config['api']['base_url'] . '/evacuation-areas/recommend', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'predicted' => $predicted
                ]);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'API request failed'
                ];
            }

            $data = $response->json();
            return [
                'success' => true,
                'data' => $data,
                'message' => 'Recommendations retrieved from System-E API'
            ];

        } catch (\Exception $e) {
            Log::error('API recommendation retrieval failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'API recommendation retrieval failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Calculate distance between two coordinates
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return round($earthRadius * $c, 2);
    }

    /**
     * Push data to System-E
     */
    public function pushToSystemE($type, $data)
    {
        if ($this->connectionType === 'database') {
            return $this->pushToDatabase($type, $data);
        } elseif ($this->connectionType === 'api') {
            return $this->pushToApi($type, $data);
        }
        return ['success' => false, 'message' => 'Invalid connection type'];
    }

    /**
     * Push data to shared database
     */
    protected function pushToDatabase($type, $data)
    {
        try {
            $connection = $this->config['database']['connection'];
            $table = $this->config['tables'][$type] ?? $type;
            
            DB::connection($connection)
                ->table($table)
                ->updateOrInsert(
                    ['id' => $data['id'] ?? null],
                    $data
                );

            return [
                'success' => true,
                'message' => "Data pushed to System-E database"
            ];
        } catch (\Exception $e) {
            Log::error('Push to database failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Push failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Push data to API
     */
    protected function pushToApi($type, $data)
    {
        try {
            $response = Http::timeout($this->config['api']['timeout'])
                ->withToken($this->config['api']['token'])
                ->post($this->config['api']['base_url'] . '/' . $type, $data);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'API request failed'
                ];
            }

            return [
                'success' => true,
                'message' => "Data pushed to System-E API"
            ];
        } catch (\Exception $e) {
            Log::error('Push to API failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'API push failed: ' . $e->getMessage()
            ];
        }
    }
}
