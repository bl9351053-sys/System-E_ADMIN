<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LoginHistoryController extends Controller
{
  
    public function index(Request $request): JsonResponse
    {
        $query = LoginHistory::with('user:id,name,email')
            ->orderBy('created_at', 'desc');

        if ($request->has('success')) {
            $query->where('success', $request->boolean('success'));
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->has('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('created_at', '<=', $request->end_date);
        }

        $loginHistories = $query->get();

        return response()->json($loginHistories);
    }

  
    public function statistics(): JsonResponse
    {
        $totalAttempts = LoginHistory::count();
        $successfulLogins = LoginHistory::where('success', true)->count();
        $failedLogins = LoginHistory::where('success', false)->count();

        $recentAttempts = LoginHistory::where('created_at', '>=', now()->subDay())->count();
        $recentSuccessful = LoginHistory::where('success', true)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        return response()->json([
            'total_attempts' => $totalAttempts,
            'successful_logins' => $successfulLogins,
            'failed_logins' => $failedLogins,
            'success_rate' => $totalAttempts > 0 ? round(($successfulLogins / $totalAttempts) * 100, 2) : 0,
            'recent_attempts' => $recentAttempts,
            'recent_successful' => $recentSuccessful,
        ]);
    }
}
