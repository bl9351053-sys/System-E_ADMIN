<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Exception;

class TestDatabaseConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test database connection and display configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Database Connection...');
        $this->newLine();

        // Display current configuration
        $connection = config('database.default');
        $this->info("Current Connection: {$connection}");
        
        $config = config("database.connections.{$connection}");
        
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', $config['driver'] ?? 'N/A'],
                ['Host', $config['host'] ?? 'N/A'],
                ['Port', $config['port'] ?? 'N/A'],
                ['Database', $config['database'] ?? 'N/A'],
                ['Username', $config['username'] ?? 'N/A'],
                ['Password', $config['password'] ? '***SET***' : '***EMPTY***'],
            ]
        );

        $this->newLine();

        // Test connection
        try {
            $this->info('Attempting to connect...');
            DB::connection()->getPdo();
            
            $this->newLine();
            $this->components->success('✓ Database connection successful!');
            
            // Get database name
            $dbName = DB::connection()->getDatabaseName();
            $this->info("Connected to database: {$dbName}");
            
            // Test query
            $this->newLine();
            $this->info('Testing query execution...');
            $result = DB::select('SELECT VERSION() as version');
            
            if (!empty($result)) {
                $this->components->success('✓ Query execution successful!');
                $this->info("MySQL Version: {$result[0]->version}");
            }
            
            // Check if tables exist
            $this->newLine();
            $this->info('Checking for tables...');
            $tables = DB::select('SHOW TABLES');
            
            if (empty($tables)) {
                $this->components->warn('⚠ No tables found. Run: php artisan migrate');
            } else {
                $this->components->success('✓ Found ' . count($tables) . ' table(s)');
            }
            
            return Command::SUCCESS;
            
        } catch (Exception $e) {
            $this->newLine();
            $this->components->error('✗ Database connection failed!');
            $this->newLine();
            $this->error('Error: ' . $e->getMessage());
            $this->newLine();
            
            // Provide helpful suggestions
            $this->warn('Common solutions:');
            $this->line('1. Verify MySQL is running');
            $this->line('2. Check credentials in .env file');
            $this->line('3. Ensure database exists: CREATE DATABASE ' . ($config['database'] ?? 'your_database') . ';');
            $this->line('4. Verify user has access to the database');
            $this->line('5. Run: php artisan config:clear');
            
            return Command::FAILURE;
        }
    }
}
