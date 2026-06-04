<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('consent_signatories', 'type')) {
            Schema::table('consent_signatories', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }

    public function down(): void
    {
        Schema::table('consent_signatories', function (Blueprint $table) {
            $table->enum('type', ['patient', 'guardian', 'staff'])->after('consent_form_id');
        });
    }
};
