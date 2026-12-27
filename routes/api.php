
<?php

use App\Http\Controllers\Api\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('api.contact.store');

Route::post('/migration-preflight', function (Request $request) {
    $expectedToken = (string) config('services.db_diagnostic_token');
    $providedToken = (string) $request->header('X-Migration-Token');

    if (
        $expectedToken === '' ||
        !hash_equals($expectedToken, $providedToken)
    ) {
        abort(404);
    }

    if (!app()->environment('production')) {
        abort(404);
    }

    try {
        $connection = DB::connection();

        if ($connection->getDatabaseName() !== 'portfolio_db') {
            abort(404);
        }

        Artisan::call('migrate', [
            '--pretend' => true,
            '--force' => true,
        ]);

        return response()->json([
            'success' => true,
            'database' => $connection->getDatabaseName(),
            'pretend_mode' => true,
            'database_modified' => false,
            'migration_preview' => Artisan::output(),
        ]);
    } catch (\Throwable $exception) {
        report($exception);

        return response()->json([
            'success' => false,
            'message' => 'Migration preflight failed. Check Render logs.',
        ], 500);
    }
})->middleware('throttle:1,10');
