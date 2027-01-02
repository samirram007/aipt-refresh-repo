<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->date('dob')->nullable();
            $table->date('doj')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('education')->nullable();
            $table->string('pan')->nullable();
            $table->uuid('department_id')->nullable();
            $table->uuid('designation_id')->nullable();
            $table->uuid('shift_id')->nullable();
            $table->uuid('grade_id')->nullable();
            $table->uuid('employee_group_id')->nullable();

            $table->string('status')->default('active');
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
