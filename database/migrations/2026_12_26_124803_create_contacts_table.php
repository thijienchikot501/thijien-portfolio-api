
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the contacts table.
     */
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            $table->string('name', 120);
            $table->string('email', 180)->index();
            $table->string('subject', 200);
            $table->text('message');

            $table->string('status', 30)
                ->default('new')
                ->index();

            $table->timestamps();

            // Supports duplicate-submission checks.
            $table->index(
                ['email', 'subject', 'created_at'],
                'contacts_duplicate_check_index'
            );
        });
    }

    /**
     * Drop the contacts table.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
