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
    Schema::create('outpatient_cares', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke tabel patients
        $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
        // Foreign Key ke tabel doctors
        $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
        // Foreign Key ke tabel diseases
        $table->foreignId('disease_id')->constrained('diseases')->onDelete('cascade');
        $table->date('check_in_date');
        $table->text('symptoms');
        $table->text('diagnosis')->nullable();
        $table->text('treatment')->nullable();
        $table->decimal('cost', 10, 2)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outpatient_cares');
    }
};
