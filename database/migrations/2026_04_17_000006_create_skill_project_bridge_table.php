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
        Schema::create('skill_project_bridge', function (Blueprint $table) {
            $table->unsignedBigInteger('NoSkill');
            $table->unsignedBigInteger('NoProyek');
            $table->timestamps();

            $table->primary(['NoSkill', 'NoProyek']);
            $table->foreign('NoSkill')->references('NoSkill')->on('skills')->onDelete('cascade');
            $table->foreign('NoProyek')->references('NoProyek')->on('projects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_project_bridge');
    }
};
