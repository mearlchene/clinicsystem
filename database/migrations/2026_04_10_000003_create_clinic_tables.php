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
        Schema::create('staff', function (Blueprint $table) {
            $table->id('staff_id');
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('position');
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id('doctor_id');
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('license_no')->unique();
            $table->string('specialization');
        });

        Schema::create('patients', function (Blueprint $table) {
            $table->id('patient_id');
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('blood_type', 10)->nullable();
            $table->text('allergies')->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
        });

        Schema::create('medicines', function (Blueprint $table) {
            $table->id('medicine_id');
            $table->string('medicine_name');
            $table->string('category');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock_qty')->default(0);
            $table->date('expiry_date');
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id('appointment_id');
            $table->foreignId('patient_id')->constrained('patients', 'patient_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors', 'doctor_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('appointment_date');
            $table->time('preferred_time');
            $table->string('appointment_type');
            $table->text('reason')->nullable();
            $table->string('status', 50)->default('pending');
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id('prescription_id');
            $table->foreignId('patient_id')->constrained('patients', 'patient_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors', 'doctor_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('prescription_date');
            $table->string('status', 50)->default('active');
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id('sale_id');
            $table->foreignId('patient_id')->constrained('patients', 'patient_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('staff_id')->constrained('staff', 'staff_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('sale_date');
            $table->decimal('total_amount', 12, 2)->default(0);
        });

        Schema::create('prescription_details', function (Blueprint $table) {
            $table->id('presc_detail_id');
            $table->foreignId('prescription_id')->constrained('prescriptions', 'prescription_id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines', 'medicine_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantity');
        });

        Schema::create('sale_details', function (Blueprint $table) {
            $table->id('sale_detail_id');
            $table->foreignId('sale_id')->constrained('sales', 'sale_id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines', 'medicine_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('subtotal', 12, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_details');
        Schema::dropIfExists('prescription_details');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('staff');
    }
};
