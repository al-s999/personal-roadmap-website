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
        Schema::create('courses_resources', function (Blueprint $table) {
            $table->id('NoResource');
            $table->unsignedBigInteger('NoSkill')->nullable();
            $table->string('NamaKursus', 150);
            $table->string('Platform', 100)->nullable();
            $table->text('LinkResource')->nullable();
            $table->string('Status', 50)->nullable();
            $table->timestamps();

            $table->foreign('NoSkill')->references('NoSkill')->on('skills')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses_resources');
    }
};
