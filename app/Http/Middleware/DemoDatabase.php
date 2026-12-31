<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Demo mode: every visitor works in a private copy of the demo database.
 * Nobody sees what another visitor typed, and copies are deleted after two hours.
 */
class DemoDatabase
{
    private const MAX_AGE = 7200;

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('drms.demo')) {
            return $next($request);
        }

        $key = $request->session()->get('demo_key');

        // Page views before the login need no database copy.
        if (! $key && ! $request->isMethod('post')) {
            return $next($request);
        }

        if (! is_string($key) || ! preg_match('/^[a-f0-9]{32}$/', $key)) {
            $key = bin2hex(random_bytes(16));
            $request->session()->put('demo_key', $key);
        }

        $directory = storage_path('app/demo');
        $file = "{$directory}/visitor-{$key}.sqlite";

        if (! is_file($file)) {
            $this->deleteOldCopies($directory);
            copy("{$directory}/template.sqlite", $file);
        }
        touch($file);

        config([
            'database.default' => 'demo',
            'database.connections.demo' => ['driver' => 'sqlite', 'database' => $file, 'prefix' => '', 'foreign_key_constraints' => true],
        ]);
        DB::purge('demo');

        return $next($request);
    }

    private function deleteOldCopies(string $directory): void
    {
        foreach (glob("{$directory}/visitor-*.sqlite") ?: [] as $file) {
            if (@filemtime($file) < time() - self::MAX_AGE) {
                @unlink($file);
            }
        }
    }
}
