<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_positions', function (Blueprint $table) {
            $table->string('required_skills', 255)->default('HTML, CSS, JavaScript, SQL')->after('vacancies');
        });
    }

    public function down(): void
    {
        Schema::table('company_positions', function (Blueprint $table) {
            $table->dropColumn('required_skills');
        });
    }
};