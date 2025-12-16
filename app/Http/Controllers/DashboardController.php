<?php

namespace App\Http\Controllers;

use App\Models\DisasterUpdate;
use App\Models\DisasterPrediction;
use App\Models\EvacuationArea;
use App\Models\Facility;
use App\Models\Family;
use App\Models\Evacuee;
use App\Services\SystemEService;
use App\Services\ForecastService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    protected $systemEService;
    protected $forecastService;

    public function __construct(SystemEService $systemEService, ForecastService $forecastService)
    {
        $this->systemEService = $systemEService;
        $this->forecastService = $forecastService;
    }



    public function apiDashboard()
    {
        try {
            $stats = [
                'total_members' => Family::where('status', 'evacuated')->sum('total_members'),
                'total_families' => Family::where('status', 'evacuated')->count(),
                'total_evacuation_areas' => EvacuationArea::count(),
                'available_evacuation_areas' => EvacuationArea::where('status', 'available')->count(),
                'total_facilities' => Facility::count(),
                'operational_facilities' => Facility::where('status', 'operational')->count(),
                'active_predictions' => DisasterPrediction::where('valid_until', '>=', now())->count(),
            ];

            $evacuationAreaData = EvacuationArea::select('name', 'current_occupancy', 'capacity')->get();
            $facilityStatusData = Facility::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get();
            $familyStatusData = Family::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get();

            $criticalPredictions = DisasterPrediction::where('severity', 'critical')
                ->where('valid_until', '>=', now())
                ->latest()
                ->take(5)
                ->get();

            $forecastData = $this->forecastService->getForecastData();
            $latestForecast = $this->forecastService->getLatestForecastedEvacuees($forecastData);

            $updateTypes = DisasterUpdate::selectRaw('disaster_type, COUNT(*) as count')
                ->groupBy('disaster_type')
                ->pluck('count', 'disaster_type');

            $predictionTypes = DisasterPrediction::selectRaw('disaster_type, COUNT(*) as count')
                ->groupBy('disaster_type')
                ->pluck('count', 'disaster_type');

            $disasterTypeData = collect();

            foreach (array_unique(array_merge($updateTypes->keys()->toArray(), $predictionTypes->keys()->toArray())) as $type) {
                $count = ($updateTypes[$type] ?? 0) + ($predictionTypes[$type] ?? 0);
                $disasterTypeData->push([
                    'disaster_type' => $type,
                    'count' => $count
                ]);
            }

            return response()->json([
                'stats' => $stats,
                'evacuationAreaData' => $evacuationAreaData,
                'facilityStatusData' => $facilityStatusData,
                'familyStatusData' => $familyStatusData,
                'criticalPredictions' => $criticalPredictions,
                'forecastData' => $forecastData,
                'latestForecast' => $latestForecast,
                'disasterTypeData' => $disasterTypeData,
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard API error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }


    /**
     * Auto-sync data from System-E
     */
    protected function autoSyncFromSystemE()
    {
        try {
            if (!config('systeme.sync.auto_sync', false)) {
                return;
            }

            $cacheKey = 'systeme_last_sync';
            $syncInterval = config('systeme.sync.sync_interval', 300); // seconds
            
            if (Cache::has($cacheKey)) {
                return; 
            }

            if (!$this->systemEService->isConnected()) {
                Log::warning('System-E auto-sync skipped: Not connected');
                return;
            }

            $result = $this->systemEService->syncAll();
            
            Cache::put($cacheKey, now(), $syncInterval);
            
            if ($result['success']) {
                Log::info('System-E auto-sync completed: ' . $result['total_synced'] . ' records synced');
            } else {
                Log::warning('System-E auto-sync completed with errors');
            }
        } catch (\Exception $e) {
            Log::error('System-E auto-sync failed: ' . $e->getMessage());
        }
    }
}
