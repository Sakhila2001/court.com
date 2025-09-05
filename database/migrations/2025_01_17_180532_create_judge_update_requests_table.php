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
        Schema::create('judge_update_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('judge_id');
            $table->string('update_title');
            $table->text('update_request_details');
            $table->json('update_request_attachments')->nullable();
            $table->unsignedBigInteger('update_requested_by');
            $table->timestamp('update_requested_at')->nullable();
            $table->tinyInteger('update_request_status')->default(0); // 0 = Pending, 1 = Approved, 2 = Rejected
            $table->timestamps();
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('judge_update_requests');
    }
};
