<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Logout;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RecordLoginAttempt
{
    public function handle($event): void
    {
        try {
            Log::info('RecordLoginAttempt listener invoked', ['event' => get_class($event), 'db' => DB::getDatabaseName(), 'default_connection' => config('database.default')]);
            if ($event instanceof Login) {
                $email = $this->safeGetEmail($event->user);
                Log::info('RecordLoginAttempt handling Login event', ['userId' => $event->user->id ?? null, 'email' => $email]);
                $record = LoginHistory::create([
                    'user_id' => $event->user->id ?? null,
                    'email' => $email,
                    'ip_address' => Request::ip(),
                    'user_agent' => Request::userAgent(),
                    'success' => true,
                ]);
                if (isset($record)) {
                    Log::info('RecordLoginAttempt created LoginHistory record', ['id' => $record->id]);
                }
            } elseif ($event instanceof Failed) {
                Log::info('RecordLoginAttempt handling Failed event', ['credentials' => $event->credentials ?? null]);
                $record = LoginHistory::create([
                    'user_id' => null,
                    'email' => $event->credentials['email'] ?? null,
                    'ip_address' => Request::ip(),
                    'user_agent' => Request::userAgent(),
                    'success' => false,
                ]);
                if (isset($record)) {
                    Log::info('RecordLoginAttempt created LoginHistory record', ['id' => $record->id]);
                }
            } elseif ($event instanceof Logout) {
                $email = $this->safeGetEmail($event->user);
                Log::info('RecordLoginAttempt handling Logout event', ['userId' => $event->user->id ?? null, 'email' => $email]);
                $record = LoginHistory::create([
                    'user_id' => $event->user->id ?? null,
                    'email' => $email,
                    'ip_address' => Request::ip(),
                    'user_agent' => Request::userAgent(),
                    'success' => true,
                ]);
                if (isset($record)) {
                    Log::info('RecordLoginAttempt created LoginHistory record', ['id' => $record->id]);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Unable to record login attempt', ['message' => $e->getMessage(), 'exception' => $e]);
        }
    }

    private function safeGetEmail($user): ?string
    {
        if (!$user) {
            return null;
        }
        try {
            return $user->email;
        } catch (\Throwable $e) {
            Log::warning('Failed to decrypt user email for login history', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
