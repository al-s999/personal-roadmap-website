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
        Schema::create('certifications', function (Blueprint $table) {
            $table->id('NoSertifikasi');
            $table->unsignedBigInteger('NoSkill')->nullable();
            $table->string('NamaSertifikat', 150);
            $table->string('LembagaPenerbit', 100)->nullable();
            $table->date('TglKedaluwarsa')->nullable();
            $table->timestamps();

            $table->foreign('NoSkill')->references('NoSkill')->on('skills')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
