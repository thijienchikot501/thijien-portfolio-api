<?php

namespace App\Http\Controllers\Api;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RunProductionMigrationsController
{
    /**
     * Expected database name — hard guard against running against the wrong DB.
     */
    private const EXPECTED_DATABASE = 'portfolio_db';

    public function __invoke(Request $request, Kernel $kernel): JsonResponse
    {
        // 1. Verify the diagnostic token (constant-time comparison).
        $expectedToken = (string) config('services.db_diagnostic_token');
        $providedToken = (string) $request->header('X-Migration-Token');

        if ($expectedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
            Log::warning('Invalid migration token attempt', [
                'ip' => $request->ip(),
            ]);

            abort(404);
        }

        // 2. Production environment only.
        if (! app()->environment('production')) {
            abort(404);
        }

        // 3. Resolve the default connection and verify it is the intended database.
        $connection = DB::connection();
        $databaseName = $connection->getDatabaseName();

        if ($databaseName !== self::EXPECTED_DATABASE) {
            Log::warning('Migration cancelled: unexpected database', [
                'database' => $databaseName,
            ]);

            return response()->json([
                'success'  => false,
                'message'  => 'Unexpected database. Migration cancelled.',
                'database' => $databaseName,
            ], 403);
        }

        try {
            // 4. Dry-run first so we know whether anything will actually change.
            $kernel->call('migrate', [
                '--pretend'  => true,
                '--force'    => true,
                '--database' => $connection->getName(),
            ]);
            $preview = $kernel->output();
            $hasPending = trim($preview) !== ''
                && ! str_contains($preview, 'Nothing to migrate');

            // 5. Execute pending migrations for real.
            $exitCode = $kernel->call('migrate', [
                '--force'    => true,
                '--database' => $connection->getName(),
            ]);
            $output = $kernel->output();

            // 6. Fail loudly if the migration command exited non-zero.
            if ($exitCode !== 0) {
                report(new \RuntimeException(
                    "migrate exited with code {$exitCode}:\n{$output}"
                ));

                return response()->json([
                    'success' => false,
                    'message' => 'Production migration failed.',
                    'exit_code' => $exitCode,
                    'output'  => $output,
                ], 500);
            }

            // 7. Success response.
            return response()->json([
                'success'           => true,
                'database'          => $databaseName,
                'pretend_mode'      => false,
                'database_modified' => $hasPending,
                'migration_output'  => $output,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Production migration failed.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}