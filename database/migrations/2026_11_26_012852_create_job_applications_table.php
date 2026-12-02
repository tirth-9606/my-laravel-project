<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->string('full_name', 100);
            $table->date('dob');
            $table->string('gender', 10);
            $table->string('email', 100);
            $table->string('mobile', 15);
            $table->string('city', 50);
            $table->text('address');
            $table->string('qualification', 50);
            $table->integer('passing_year');
            $table->string('college', 150);
            $table->decimal('percentage', 5, 2);
            $table->string('position', 100);
            $table->decimal('experience', 4, 1);
            $table->decimal('expected_salary', 10, 2);
            $table->text('skills');
            $table->text('cover_letter');
            $table->string('resume_path', 255);
            $table->string('status', 30)->default('Submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};