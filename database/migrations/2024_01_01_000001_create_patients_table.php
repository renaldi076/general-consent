<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tanggal_lahir');
            $table->string('nomor_rekam_medis', 20)->unique();
            $table->string('nik', 16)->unique();
            $table->text('alamat');
            $table->string('no_telepon', 20);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['nama', 'nomor_rekam_medis', 'nik']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
