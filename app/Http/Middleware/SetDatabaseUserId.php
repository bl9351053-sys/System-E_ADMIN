<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SetDatabaseUserId
{
    
    public function handle($request, Closure $next)
    {
        $id = Auth::id();

        if ($id) {
            DB::statement('SET @current_user_id = ?;', [$id]);
        } else {
            DB::statement('SET @current_user_id = NULL;');
        }

        return $next($request);
    }
}
