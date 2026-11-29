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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique()->index(); // Contoh: FK-202610-089
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Guest = NULL
            $table->string('customer_name');
            $table->string('customer_wa')->index();
            $table->string('laptop_brand_series'); // Contoh: ASUS ROG Zephyrus G14
            $table->text('issue_complaint');
            $table->string('delivery_method')->default('pickup_courier'); // pickup_courier, drop_off_delivery
            $table->text('pickup_address')->nullable();
            $table->date('scheduled_date');
            $table->string('scheduled_time_slot'); // Contoh: 09:00 - 12:00, 13:00 - 16:00
            $table->string('status')->default('pending'); // pending, picked_up, diagnosing, in_progress, ready_to_return, completed, cancelled
            
            // Kolom checklist kondisi & media digital (PostgreSQL JSONB)
            $table->jsonb('initial_condition_notes')->nullable(); // Checklist kelengkapan, fisik, lecet, charger
            $table->jsonb('images_before_after')->nullable(); // Foto kondisi sebelum & sesudah servis

            // Pencatatan suhu & performa
            $table->decimal('temp_before_celsius', 5, 2)->nullable(); // Suhu awal sebelum dibongkar
            $table->decimal('temp_after_celsius', 5, 2)->nullable(); // Suhu akhir setelah repasta
            $table->string('final_temp_drop')->nullable(); // Contoh ringkas: "89°C -> 71°C (-18°C)"
            
            // Finansial & Loyalty
            $table->boolean('is_using_free_voucher')->default(false);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

