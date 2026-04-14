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
        Schema::table('prescriptions', function (Blueprint $table) {
            if (! Schema::hasColumn('prescriptions', 'notification_read')) {
                $table->boolean('notification_read')->default(false)->after('status');
            }
        });

        Schema::table('sales', function (Blueprint $table) {
            if (! Schema::hasColumn('sales', 'prescription_id')) {
                $table->foreignId('prescription_id')
                    ->nullable()
                    ->after('patient_id')
                    ->constrained('prescriptions', 'prescription_id')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'prescription_id')) {
                $table->dropConstrainedForeignId('prescription_id');
            }
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            if (Schema::hasColumn('prescriptions', 'notification_read')) {
                $table->dropColumn('notification_read');
            }
        });
    }
};
