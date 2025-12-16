<?php

namespace App\Http\Middleware;

use App\Services\SystemEService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AutoSyncSystemE
{
    protected $systemEService;

    public function __construct(SystemEService $systemEService)
    {
        $this->systemEService = $systemEService;
    }

    
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET')) {
            $this->autoSync();
        }

        return $next($request);
    }

    
    protected function autoSync()
    {
        try {
            if (!config('systeme.sync.auto_sync', false)) {
                return;
            }

            $cacheKey = 'systeme_auto_sync_lock';
            $syncInterval = config('systeme.sync.sync_interval', 300);
            
            if (Cache::has($cacheKey)) {
                return; 
            }

            if (!$this->systemEService->isConnected()) {
                return;
            }

            Cache::put($cacheKey, true, $syncInterval);

            $result = $this->systemEService->syncAll();
            
            if ($result['success']) {
                Log::info('Auto-sync from System-E: ' . $result['total_synced'] . ' records synced');
            }
        } catch (\Exception $e) {
            Log::error('Auto-sync error: ' . $e->getMessage());
        }
    }
}
