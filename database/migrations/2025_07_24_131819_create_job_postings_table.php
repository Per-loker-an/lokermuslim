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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_profile_id')->constrained('company_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('salary_range');
            $table->text('requirements');
            $table->string('contact_whatsapp');
            $table->string('contact_email');
            $table->string('application_link')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->string('location')->nullable();
            $table->enum('job_type', ['full_time', 'part_time', 'contract', 'internship', 'freelance'])->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_flagged')->default(false);
            $table->text('admin_notes')->nullable();
            $table->timestamp('flagged_at')->nullable();
            $table->unsignedBigInteger('flagged_by')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->timestamps();

            $table->foreign('flagged_by')->references('id')->on('users')->onDelete('set null');
            $table->index('is_flagged');
            $table->index('status');
            $table->index(['status', 'is_flagged']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
