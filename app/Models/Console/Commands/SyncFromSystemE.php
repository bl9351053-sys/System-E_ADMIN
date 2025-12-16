<?php

namespace App\Console\Commands;

use App\Services\SystemEService;
use Illuminate\Console\Command;

class SyncFromSystemE extends Command
{
    protected $signature = 'systeme:sync {--type=all : Type of data to sync (all, predictions, evacuation-areas)}';
    protected $description = 'Sync data from System-E to System-E Admin';

    protected $systemEService;

    public function __construct(SystemEService $systemEService)
    {
        parent::__construct();
        $this->systemEService = $systemEService;
    }

    public function handle()
    {
        $this->info('Starting System-E data synchronization...');

        // Check connection
        if (!$this->systemEService->isConnected()) {
            $this->error('❌ Cannot connect to System-E. Please check your configuration.');
            return 1;
        }

        $this->info('✓ Connected to System-E');

        $type = $this->option('type');

        switch ($type) {
            case 'predictions':
                $result = $this->systemEService->syncPredictions();
                $this->displayResult('Predictions', $result);
                break;

            case 'evacuation-areas':
                $result = $this->systemEService->syncEvacuationAreas();
                $this->displayResult('Evacuation Areas', $result);
                break;

            case 'all':
            default:
                $this->info('Syncing all data types...');
                $result = $this->systemEService->syncAll();
                
                $this->table(
                    ['Type', 'Status', 'Synced', 'Message'],
                    collect($result['details'])->map(function ($detail, $type) {
                        return [
                            ucfirst(str_replace('_', ' ', $type)),
                            $detail['success'] ? '✓' : '✗',
                            $detail['synced'] ?? 0,
                            $detail['message']
                        ];
                    })->toArray()
                );
                
                if ($result['success']) {
                    $this->info('✓ ' . $result['message']);
                } else {
                    $this->warn('⚠ ' . $result['message']);
                    $this->newLine();
                    $this->info('Tip: Check if System-E database has data in these tables.');
                }
                break;
        }

        return 0;
    }

    protected function displayResult($type, $result)
    {
        if ($result['success']) {
            $this->info("✓ {$type}: " . $result['message']);
        } else {
            $this->error("✗ {$type}: " . $result['message']);
        }
    }
}
