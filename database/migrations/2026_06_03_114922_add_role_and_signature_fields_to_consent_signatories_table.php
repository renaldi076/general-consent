<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consent_signatories', function (Blueprint $table) {
            $table->enum('role', ['patient_representative', 'hospital_staff'])->after('consent_form_id');
            $table->date('tanggal_ttd')->nullable()->after('hubungan_dengan_pasien');
            $table->time('jam_ttd')->nullable()->after('tanggal_ttd');
        });
    }

    public function down(): void
    {
        Schema::table('consent_signatories', function (Blueprint $table) {
            $table->dropColumn(['role', 'tanggal_ttd', 'jam_ttd']);
        });
    }
};