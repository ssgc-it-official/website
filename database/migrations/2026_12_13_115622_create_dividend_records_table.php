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
        Schema::create('dividend_records', function (Blueprint $table) {
            $table->id();
            $table->string('d_issue', 100)->nullable();
            $table->string('serial_number', 50)->nullable();
            $table->string('folio_number', 100)->index('idx_folio_number');
            $table->string('warrant_number', 100)->nullable();
            $table->string('shareholder_name', 255)->nullable();
            $table->text('address')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('status', 100)->nullable();
            $table->string('cnic', 20)->nullable();
            $table->string('father_name', 100)->nullable(); // varbinary(100)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dividend_records');
    }
};
