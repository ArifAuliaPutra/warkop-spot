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
        Schema::create('warkops', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('area', 100);
            $table->string('address');
            $table->unsignedInteger('outlet_estimate')->default(5);
            $table->string('open_hours', 50)->default('08:00 - 24:00');
            $table->enum('current_status', ['sepi', 'sedang', 'penuh'])->default('sepi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warkops');
    }
};
