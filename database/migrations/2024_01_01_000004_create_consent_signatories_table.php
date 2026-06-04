<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consent_signatories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consent_form_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['patient', 'guardian', 'staff']);
            $table->string('nama');
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('hubungan_dengan_pasien')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_signatories');
    }
};
