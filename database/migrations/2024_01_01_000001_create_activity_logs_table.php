<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tableName  = config('audit-pro.table', 'activity_logs');
        $connection = config('audit-pro.connection');

        Schema::connection($connection)->create($tableName, function (Blueprint $table) {
            $table->id();

            // ==== Event ====
            $table->string('event', 50)->index();          // created, updated, deleted, restored
            $table->string('description')->nullable();     // human-readable description

            // ==== Subject (the model being tracked) ====
            $table->string('subject_type')->index();       // e.g. App\Models\User
            $table->unsignedBigInteger('subject_id')->index();
            $table->string('subject_label')->nullable();   // e.g. model __toString or name

            // ==== Causer (the user who did it) ====
            $table->unsignedBigInteger('causer_id')->nullable()->index();
            $table->string('causer_type')->nullable();     // polymorphic (for multi-auth)
            $table->string('causer_name')->nullable();
            $table->string('causer_email')->nullable();

            // ==== Properties (before / after) ====
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('changed_fields')->nullable();    // list of changed field names

            // ==== Request Metadata ====
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device', 30)->nullable();      // desktop, mobile, tablet
            $table->string('browser', 50)->nullable();
            $table->string('platform', 50)->nullable();

            // ==== Extra ====
            $table->json('extra')->nullable();             // arbitrary metadata bag
            $table->string('batch_uuid', 36)->nullable()->index(); // group related events
            $table->string('url')->nullable();
            $table->string('method', 10)->nullable();

            $table->timestamps();

            // Composite indexes for common query patterns
            $table->index(['subject_type', 'subject_id'], 'idx_subject');
            $table->index(['causer_id', 'causer_type'], 'idx_causer');
            $table->index(['event', 'created_at'], 'idx_event_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName  = config('audit-pro.table', 'activity_logs');
        $connection = config('audit-pro.connection');

        Schema::connection($connection)->dropIfExists($tableName);
    }
};
