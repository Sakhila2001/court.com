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
        Schema::create('case_category', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('created_by')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0: active, 1: inactive');
            $table->unsignedBigInteger('user_id'); // ID of the user making the request
            $table->text('details')->nullable(); // Details of the update request
            $table->json('attachments')->nullable(); // JSON array of file paths for attachments
            $table->boolean('is_approved')->default(false); // Approval status
            $table->unsignedBigInteger('approved_by')->nullable(); // Admin ID who approved
            $table->timestamp('approved_at')->nullable(); // Timestamp of approval

            $table->text('update_request_details')->nullable();
            $table->string('update_request_attachments')->nullable(); // JSON to store multiple attachments
            $table->unsignedBigInteger('update_requested_by')->nullable();
            $table->integer('update_request_status')->default(0); // 0 = Pending, 1 = Approved, 2 = Rejected
            $table->timestamp('update_requested_at')->nullable();
            $table->string('update_title')->nullable();

            $table->timestamp('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by');
            $table->tinyInteger('is_delete')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_category');
    }
};
