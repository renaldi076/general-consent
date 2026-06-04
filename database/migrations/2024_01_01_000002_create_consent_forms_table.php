<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consent_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->enum('status', ['draft', 'completed', 'voided'])->default('draft');

            // Section I: Persetujuan Perawatan
            $table->boolean('consent_treatment')->default(false);
            $table->timestamp('consent_treatment_at')->nullable();

            // Section II: Pelepasan Informasi
            $table->boolean('consent_info_release')->default(false);

            // Section III: Hak dan Kewajiban
            $table->boolean('acknowledged_rights')->default(false);
            $table->timestamp('acknowledged_rights_at')->nullable();

            // Section IV: Informasi Rawat Inap
            $table->boolean('is_inpatient')->default(false);
            $table->string('room_class')->nullable();
            $table->string('treating_doctor')->nullable();
            $table->date('admission_date')->nullable();

            // Section V: Privasi
            $table->boolean('allow_visitor_access')->default(true);
            $table->text('restricted_visitor_names')->nullable();

            // Section VI: Informasi Biaya
            $table->boolean('consent_cost_info')->default(false);

            // Section VII: Tanda Tangan
            $table->timestamp('signed_at')->nullable();

            // Voiding
            $table->foreignId('voided_by')->nullable()->constrained('users');
            $table->timestamp('voided_at')->nullable();
            $table->string('void_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_forms');
    }
};
