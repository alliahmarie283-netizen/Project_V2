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
        Schema::create('ph_province', function (Blueprint $table) {
            $table->id();
            $table->string('psgcCode')->nullable();
            $table->text('provDesc')->nullable();
            $table->string('regCode')->nullable();
            $table->string('provCode')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ph_province');
    }
};
