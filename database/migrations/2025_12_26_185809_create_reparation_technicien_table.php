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
        if (!Schema::hasTable('reparation_technicien')) {
            Schema::create('reparation_technicien', function (Blueprint $table) {
                $table->id();
                $table->integer('reparation_id');
                $table->integer('technicien_id');
                $table->unique(['reparation_id', 'technicien_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparation_technicien');
    }
};
