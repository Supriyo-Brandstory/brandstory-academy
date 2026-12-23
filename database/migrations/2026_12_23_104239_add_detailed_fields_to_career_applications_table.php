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
        Schema::table('career_applications', function (Blueprint $table) {
            $table->unsignedBigInteger('career_job_id')->nullable()->after('id')->index();
            $table->string('phone_country_iso', 10)->default('IN')->after('phone_country_code');
            $table->string('gender', 50)->nullable()->after('email');
            $table->string('nationality_code', 10)->nullable()->after('nationality');
            $table->date('date_of_birth')->nullable()->after('nationality_code');
            $table->unsignedInteger('experience_years')->nullable()->after('date_of_birth');
            $table->unsignedInteger('experience_months')->nullable()->after('experience_years');
            $table->decimal('current_salary', 12, 2)->nullable()->after('experience_months');
            $table->decimal('expected_salary', 12, 2)->nullable()->after('current_salary');
            $table->unsignedInteger('available_to_join_days')->nullable()->after('expected_salary');
            $table->string('current_location')->nullable()->after('available_to_join_days');
            $table->text('experience_details')->nullable()->after('current_location');
            $table->text('education_details')->nullable()->after('experience_details');
            $table->text('skills')->nullable()->after('education_details');
            $table->string('monday_sync_status', 20)->nullable()->after('monday_item_id');
            $table->string('position')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $table->dropColumn([
                'career_job_id',
                'phone_country_iso',
                'gender',
                'nationality_code',
                'date_of_birth',
                'experience_years',
                'experience_months',
                'current_salary',
                'expected_salary',
                'available_to_join_days',
                'current_location',
                'experience_details',
                'education_details',
                'skills',
                'monday_sync_status',
            ]);
        });
    }
};
