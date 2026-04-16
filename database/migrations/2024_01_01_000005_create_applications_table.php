<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained();
            $table->foreignId('intake_id')->constrained();
            $table->enum('application_type', ['ONLINE', 'WALK_IN'])->default('ONLINE');
            $table->enum('status', ['PENDING', 'UNDER_REVIEW', 'ADMITTED', 'REJECTED'])->default('PENDING');
            $table->json('bio_data')->nullable();
            $table->json('education_background')->nullable();
            $table->json('work_experience')->nullable();
            $table->enum('preferred_payment_method', ['MOBILE_MONEY', 'BANK', 'PAY_ON_REPORTING'])->default('PAY_ON_REPORTING');
            $table->string('admission_number')->unique()->nullable();
            $table->string('decision_reason')->nullable();
            $table->boolean('eligibility_override')->default(false);
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('admission_letter_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
