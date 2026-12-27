<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| TEMPORARY DIAGNOSTIC ROUTE — remove after production migration succeeds
|--------------------------------------------------------------------------
| Protected by X-Migration-Token header. Delete this route and this file
| section once the /api/run-production-migrations endpoint is confirmed
| working in production.
*/

Route::get('/debug-routes', function (Request $request) {
    $token = (string) config('services.db_diagnostic_token');
    $provided = (string) $request->header('X-Migration-Token');

    if ($token === '' || ! hash_equals(hash('sha256', $token), hash('sha256', $provided))) {
        abort(404);
    }

    $allRoutes = collect(Route::getRoutes())->map(fn ($r) => [
        'methods' => implode('|', $r->methods()),
        'uri'     => $r->uri(),
        'name'    => $r->getName(),
    ])->values();

    $apiRoutes = $allRoutes->filter(fn ($r) => str_starts_with($r['uri'], 'api/'));

    return response()->json([
        'app_env'          => app()->environment(),
        'app_debug'        => config('app.debug'),
        'laravel_version'  => app()->version(),
        'php_version'      => PHP_VERSION,
        'token_configured' => $token !== '' ? 'yes' : 'NO — MISCONFIGURED',
        'db_database'      => DB::connection()->getDatabaseName(),
        'db_connection'    => DB::connection()->getName() ?? config('database.default'),
        'cache_driver'     => config('cache.default'),
        'route_cache_file' => file_exists(base_path('bootstrap/cache/routes-v7.php'))
            ? 'EXISTS — may be stale'
            : 'not present',
        'total_routes'     => $allRoutes->count(),
        'api_route_count'  => $apiRoutes->count(),
        'api_routes'       => $apiRoutes,
        'migration_routes' => $allRoutes
            ->filter(fn ($r) => str_contains($r['uri'], 'migration'))
            ->values(),
    ]);
});