<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('case', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('address')->nullable();
            $table->string('case_number')->nullable();
            $table->date('filling_date')->nullable();
            $table->unsignedBigInteger('case_category_id')->nullable();
            $table->unsignedBigInteger('case_sub_category_id')->nullable();
            $table->string('plaintiff_name')->nullable();
            $table->unsignedInteger('assigned_judge_id')->nullable();
            $table->string('courtroom_number')->nullable();
            $table->date('hearing_date')->nullable();
            $table->text('case_summary')->nullable();
            $table->tinyInteger('status')->default(0); // Default to pending
            $table->string('case_documents')->nullable();
            $table->tinyInteger('case_priority')->default(0)->comment('0: High, 1: Medium, 2:Low');
            $table->string('witnesses')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_original_name')->nullable();
            $table->unsignedInteger('district_judge_id')->nullable();
            $table->date('dismissed_date')->nullable();
            $table->string('dismissed_reason')->nullable();
            $table->date('concluded_date')->nullable();
            $table->string('concluded_decision')->nullable();
            $table->date('reopened_date')->nullable();
            $table->string('reopened_by')->nullable();
            $table->string('reopened_reason')->nullable();
            $table->unsignedBigInteger('case_province')->nullable();
            $table->unsignedBigInteger('case_district')->nullable();
            $table->unsignedBigInteger('case_municipality')->nullable();
            $table->unsignedBigInteger('case_ward')->nullable();
            $table->string('update_title')->nullable();
            $table->string('created_by')->nullable();
            $table->string('case_street')->nullable();
            $table->text('update_request_details')->nullable();
            $table->string('update_request_attachments')->nullable();
            $table->unsignedBigInteger('update_requested_by')->nullable();
            $table->integer('update_request_status')->default(0); // 0 = Pending, 1 = Approved, 2 = Rejected
            $table->timestamp('update_requested_at')->nullable();
            $table->unsignedBigInteger('district_court_id')->nullable();
            $table->foreignId('deleted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case');
    }
};