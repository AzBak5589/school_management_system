<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AssignRequestId
{
    public function handle(Request $request, Closure $next)
    {
        $rid = (string) Str::ulid();
        // Attach to request
        $request->attributes->set('request_id', $rid);
        // Add to logging context
        Log::withContext(['request_id' => $rid]);
        // Make available to views
        app()->instance('request_id', $rid);
        return $next($request);
    }
}
