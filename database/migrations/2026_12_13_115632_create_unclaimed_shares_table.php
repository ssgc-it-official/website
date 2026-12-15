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
        Schema::create('unclaimed_shares', function (Blueprint $table) {
            $table->id();
            $table->string('issue_number', 10)->nullable();
            $table->string('folio_number', 15)->nullable()->index(); // Recommended for search performance
            $table->string('name', 100)->nullable();
            $table->string('number_of_shares', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unclaimed_shares');
    }
};
