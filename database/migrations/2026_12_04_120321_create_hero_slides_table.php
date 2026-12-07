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
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('tagline')->nullable();
            $table->string('title_line1');
            $table->string('title_line2')->nullable();
            $table->text('text')->nullable();
            $table->string('btn1_label')->nullable();
            $table->string('btn1_url')->nullable();
            $table->string('btn2_label')->nullable();
            $table->string('btn2_url')->nullable();
            $table->boolean('show_helpline')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
