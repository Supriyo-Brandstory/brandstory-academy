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
        Schema::create('career_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone_country_code', 10)->default('+91');
            $table->string('phone', 25);
            $table->string('nationality', 100)->nullable();
            $table->string('position');
            $table->string('experience')->nullable();
            $table->string('current_company')->nullable();
            $table->string('notice_period')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('additional_documents_path')->nullable();
            $table->string('page_url')->nullable();
            $table->string('monday_item_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_applications');
    }
};
