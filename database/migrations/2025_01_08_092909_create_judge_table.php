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
        Schema::create('judge', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('date_of_birth_in_bs'); // Date in B.S
            $table->date('date_of_appointment');
            $table->integer('age');
            $table->enum('gender', ['0', '1', '2'])->comment('0=Male, 1=Female, 2=Other');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->string('profile_pic')->nullable(); // Store file path
            $table->integer('active_service_years');

            // Citizenship Details
            $table->string('nin')->unique();
            $table->string('citizenship_number');
            $table->string('license_number')->nullable();
            $table->string('citizenship_number_frontpic')->nullable();
            $table->string('citizenship_number_backpic')->nullable();
            $table->string('nin_pic')->nullable();

            // Court Details
            $table->string('court_district');
            $table->unsignedBigInteger('district_court_id');
            $table->date('date_of_retirement')->nullable();
            $table->date('date_of_transfer')->nullable();
            $table->unsignedBigInteger('transfer_court')->nullable();
            $table->date('date_of_promotion')->nullable();
            $table->unsignedBigInteger('promotion_court')->nullable();
            $table->date('date_of_resignation')->nullable();
            $table->string('resignation_cause')->nullable();
            $table->date('date_of_suspention')->nullable();
            $table->string('suspention_cause')->nullable();
            $table->enum('status', ['0', '1', '2', '3', '4', '5', '6'])->comment('0=In Service, 1=Retired, 2=Transferred, 3=Promoted, 4=Resigned, 5=Suspended');
            $table->string('created_by')->nullable();
            $table->string('update_title')->nullable();
            $table->text('update_request_details')->nullable();
            $table->string('update_request_attachments')->nullable(); // JSON to store multiple attachments
            $table->unsignedBigInteger('update_requested_by')->nullable();
            $table->integer('update_request_status')->default(0); // 0 = Pending, 1 = Approved, 2 = Rejected
            $table->timestamp('update_requested_at')->nullable();
            $table->foreignId('deleted_by')->nullable()->constrained('users'); // Reference to users table
            $table->softDeletes(); // This will add the 'deleted_at' column
            // Timestamps
            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('judge');
    }
};
