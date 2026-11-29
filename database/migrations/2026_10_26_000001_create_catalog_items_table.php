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
        Schema::create('catalog_items', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // 'service' (atau 'treatment') dan 'sparepart'
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('badge_label')->nullable(); // contoh: 'Spare Part Asli', 'Performa Ekstrem'
            $table->string('highlight_metric')->nullable(); // contoh: '-18°C', 'ORIGINAL CELL 100%', 'UP TO 7400 MB/S'
            $table->text('description');
            $table->decimal('price_min', 12, 2);
            $table->decimal('price_max', 12, 2)->nullable();
            $table->integer('warranty_days')->default(30);
            $table->smallInteger('stamp_reward')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_items');
    }
};

