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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('gender', 20)->nullable()->after('blood_type');
            $table->date('birth_date')->nullable()->after('gender');
            $table->string('civil_status', 30)->nullable()->after('birth_date');
            $table->text('existing_conditions')->nullable()->after('allergies');
        });

        Schema::table('prescription_details', function (Blueprint $table) {
            $table->string('instructions')->nullable()->after('quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_details', function (Blueprint $table) {
            $table->dropColumn('instructions');
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'birth_date',
                'civil_status',
                'existing_conditions',
            ]);
        });
    }
};
