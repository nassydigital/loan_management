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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_number')->unique();
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            
            // Personal Information
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('marital_status')->nullable();
            
            // Contact Information
            $table->string('phone_primary');
            $table->string('phone_secondary')->nullable();
            $table->string('email')->nullable();
            $table->text('physical_address')->nullable();
            $table->string('district')->nullable();
            $table->string('village')->nullable();
            
            // Identification
            $table->string('id_type')->nullable(); // National ID, Passport, Driving License
            $table->string('id_number')->nullable();
            $table->date('id_expiry_date')->nullable();
            
            // Employment/Business
            $table->string('occupation')->nullable();
            $table->string('employer_name')->nullable();
            $table->string('business_name')->nullable();
            $table->decimal('monthly_income', 15, 2)->nullable();
            
            // Next of Kin
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_phone')->nullable();
            $table->string('next_of_kin_relationship')->nullable();
            
            // Status
            $table->enum('status', ['active', 'inactive', 'dormant', 'deceased', 'blacklisted'])->default('active');
            $table->text('blacklist_reason')->nullable();
            $table->date('last_transaction_date')->nullable();
            
            // Metadata
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};