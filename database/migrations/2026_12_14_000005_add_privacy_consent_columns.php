<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * [Indeks KAMI 5.14 / 7.10] Bukti persetujuan pemrosesan data pribadi
 * (kapan & versi kebijakan yang disetujui) serta penanda anonimisasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('privacy_consent_at')->nullable();
            $table->string('privacy_policy_version', 20)->nullable();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('privacy_consent_at')->nullable();
            $table->string('privacy_policy_version', 20)->nullable();
            $table->timestamp('anonymized_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['privacy_consent_at', 'privacy_policy_version']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['privacy_consent_at', 'privacy_policy_version', 'anonymized_at']);
        });
    }
};
