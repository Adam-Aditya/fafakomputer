<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * [Indeks KAMI 6.9–6.11] Jejak audit: siapa, melakukan apa, terhadap apa,
 * kapan, dan dari IP mana. Tabel append-only (model menolak update/delete).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event', 40)->index();             // login_success, login_failed, logout, lockout, created, updated, deleted, ...
            $table->unsignedBigInteger('user_id')->nullable()->index(); // pelaku (tanpa FK: log tetap ada walau user dihapus)
            $table->string('user_name')->nullable();          // snapshot nama/username pelaku
            $table->string('user_role', 30)->nullable();
            $table->string('auditable_type')->nullable();     // model yang terdampak
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('description', 500)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('user_agent', 500)->nullable();
            $table->string('method', 10)->nullable();
            $table->string('path', 500)->nullable();          // tanpa query string (bisa berisi data pribadi)
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
