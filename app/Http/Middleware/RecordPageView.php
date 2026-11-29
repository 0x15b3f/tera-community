<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordPageView
{
    /**
     * Lightweight visit counter for the admin dashboard.
     * Skips admin screens, Livewire calls and non-GET requests.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET')
            || $request->is('admin', 'admin/*', 'livewire/*', 'up')
            || $request->ajax()) {
            return $response;
        }

        try {
            PageView::insert([
                'path' => substr($request->path(), 0, 255),
                'ip_hash' => substr(sha1((string) $request->ip()), 0, 40),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }
}
