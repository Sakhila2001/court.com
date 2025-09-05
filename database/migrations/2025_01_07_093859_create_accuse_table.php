<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accuse', function (Blueprint $table) {
            $table->id();

            // Personal info
            $table->string('name', 30)->nullable();
            $table->string('mname', 30)->nullable();
            $table->string('lname', 30)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('date_of_birth_in_bs')->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('email', 80)->nullable();
            $table->text('profile_pic')->nullable();
            $table->string('phone', 15)->nullable();
            $table->string('marital_status', 10)
                  ->default('0')
                  ->comment('0: single, 1: married, 2: widowed, 3: separated, 4: divorced');
            $table->string('occupation', 30)->nullable();
            $table->unsignedInteger('nin')->nullable();
            $table->string('citizenship_number', 20)->nullable();
            $table->date('date_of_citizenship_issue')->nullable();
            $table->string('place_of_citizenship_issue', 30)->nullable();
            $table->string('passport_number', 20)->nullable();
            $table->string('license_number', 20)->nullable();

            // Documents
            $table->text('citizenship_number_frontpic')->nullable();
            $table->text('citizenship_number_backpic')->nullable();
            $table->text('nin_pic')->nullable();

            // Family info
            $table->string('father_name', 30)->nullable();
            $table->string('father_mname', 30)->nullable();
            $table->string('father_lname', 30)->nullable();
            $table->string('father_citizenship_number', 20)->nullable();
            $table->unsignedInteger('father_nin')->nullable();

            $table->string('mother_name', 30)->nullable();
            $table->string('mother_mname', 30)->nullable();
            $table->string('mother_lname', 30)->nullable();
            $table->string('mother_citizenship_number', 20)->nullable();
            $table->unsignedInteger('mother_nin')->nullable();

            $table->unsignedTinyInteger('spouse_gender')->nullable();
            $table->string('spouse_name', 30)->nullable();
            $table->string('spouse_citizenship_number', 20)->nullable();
            $table->unsignedInteger('spouse_nin')->nullable();

            // Permanent address
            $table->string('accused_permanent_phone', 15)->nullable();
            $table->string('accused_permanent_email', 80)->nullable();
            $table->string('accused_permanent_street', 30)->nullable();
            $table->string('accused_permanent_ward', 10)->nullable();
            $table->string('accused_permanent_province', 30)->nullable();
            $table->string('accused_permanent_district', 30)->nullable();
            $table->string('accused_permanent_municipality', 30)->nullable();
            $table->text('accused_permanent_landmark')->nullable();

            // Temporary address
            $table->string('accused_temporary_phone', 15)->nullable();
            $table->string('accused_temporary_email', 80)->nullable();
            $table->string('accused_temporary_street', 30)->nullable();
            $table->string('accused_temporary_ward', 10)->nullable();
            $table->string('accused_temporary_province', 30)->nullable();
            $table->string('accused_temporary_district', 30)->nullable();
            $table->string('accused_temporary_municipality', 30)->nullable();
            $table->text('accused_temporary_landmark')->nullable();

            // Case/court references (no constraints)
            $table->unsignedTinyInteger('case_id')->nullable();
            $table->unsignedTinyInteger('court_id')->nullable();
            $table->unsignedTinyInteger('district_judge_id')->nullable();

            // Files and case details
            $table->text('file_name')->nullable();
            $table->text('file_original_name')->nullable();
            $table->text('past_case')->nullable();
            $table->text('case_district')->nullable();
            $table->text('duration')->nullable();
            $table->date('case_date')->nullable();

            $table->tinyInteger('status')->nullable()
                  ->comment('0: clean cheat, 1: suffering, 2: contact less');
            $table->text('judgement_pdf')->nullable();

            // Tracking fields
            $table->string('created_by', 80)->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable(); // removed constrained
            $table->softDeletes();

            // Additional info
            $table->string('blood_group', 10)->nullable();
            $table->unsignedBigInteger('nationality')->nullable(); // removed constrained
            $table->unsignedBigInteger('under_age_verification')->nullable(); // removed constrained

            // Birth and citizenship
            $table->string('birth_certificate_no', 50)->nullable();
            $table->string('date_of_birth_certificate_issue', 50)->nullable();
            $table->string('place_of_birth_certificate_issue', 50)->nullable();
            $table->string('name_of_citizenship_issuing_office', 50)->nullable();
            $table->text('birth_certificate_pic')->nullable();
            $table->string('date_of_nin_issue', 50)->nullable();
            $table->string('pan_no', 50)->nullable();

            // Penalty/judgement
            $table->unsignedTinyInteger('penalty_type')->nullable();
            $table->date('judgement_date')->nullable();
            $table->string('fine_amount', 20)->nullable();
            $table->string('imprisonment_duration', 20)->nullable();
            $table->string('probation_period', 20)->nullable();
            $table->string('community_service_period', 20)->nullable();
            $table->string('compensation_victim', 20)->nullable();
            $table->string('compensation_amount', 20)->nullable();
            $table->date('penalty_start_date')->nullable();
            $table->date('penalty_end_date')->nullable();
            $table->string('penalty_status', 20)->nullable();
            $table->string('paid_amount', 20)->nullable();
            $table->string('fully_paid_amount', 20)->nullable();
            $table->date('fully_paid_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->date('appealed_date')->nullable();
            $table->json('judgement_attachments')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();

            // Set InnoDB engine and row format
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->rowFormat = 'DYNAMIC';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accuse');
    }
};
