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
        Schema::create('district_judge', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // District judge's name
            $table->json('judge_id')->nullable(); // JSON column to store judge IDs
            $table->unsignedBigInteger('district_court_id'); // Foreign key for the court
            $table->boolean('status')->default(0); // Status field (0 = active, 1 = inactive)
            $table->timestamps(); // Created at and updated at timestamps

            // Foreign key constraints
            $table->foreign('district_court_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('district_judge');
    }
};
