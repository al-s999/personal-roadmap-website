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
        Schema::create('skill_metadata', function (Blueprint $table) {
            $table->unsignedBigInteger('NoSkill')->primary();
            $table->dateTime('TglDibuat')->useCurrent();
            $table->text('CatatanKhusus')->nullable();
            $table->timestamps();

            $table->foreign('NoSkill')->references('NoSkill')->on('skills')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_metadata');
    }
};
