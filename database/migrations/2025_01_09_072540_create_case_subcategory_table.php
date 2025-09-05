<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('case_subcategory', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('case_category_id')->nullable();
            $table->string('created_by')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0: active, 1: inactive');
            $table->string('update_title')->nullable();
            $table->text('update_request_details')->nullable();
            $table->string('update_request_attachments')->nullable(); // JSON to store multiple attachments
            $table->unsignedBigInteger('update_requested_by')->nullable();
            $table->integer('update_request_status')->default(0); // 0 = Pending, 1 = Approved, 2 = Rejected
            $table->timestamp('update_requested_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_subcategory');
    }
};
