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
        Schema::create('merged_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_id')->constrained('contacts');
            $table->foreignId('merged_id')->constrained('contacts');
            $table->json('merged_data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merged_contacts');
    }
};
