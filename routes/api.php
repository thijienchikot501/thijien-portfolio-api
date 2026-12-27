
<?php

use App\Http\Controllers\Api\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('api.contact.store');

Route::get('/db-diagnostic', function (Request $request) {
    $expectedToken = (string) env('DB_DIAGNOSTIC_TOKEN');
    $providedToken = (string) $request->header('X-Diagnostic-Token');

    if (
        $expectedToken === '' ||
        !hash_equals($expectedToken, $providedToken)
    ) {
        abort(404);
    }

    try {
        DB::connection()->getPdo();

        $database = DB::connection()->getDatabaseName();

        return response()->json([
            'success' => true,
            'database_connected' => true,
            'database' => $database,
        ]);
    } catch (\Throwable $exception) {
        report($exception);

        return response()->json([
            'success' => false,
            'database_connected' => false,
            'message' => 'Database connection failed. Check server logs.',
        ], 503);
    }
})->middleware('throttle:5,1');
