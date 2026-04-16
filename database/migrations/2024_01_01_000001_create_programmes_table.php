<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->string('programme_name');
            $table->string('faculty');
            $table->unsignedTinyInteger('duration_years');
            $table->enum('study_session', ['DAY', 'EVENING', 'WEEKEND']);
            $table->string('campus');
            $table->enum('programme_level', ['CERTIFICATE', 'DIPLOMA', 'DEGREE']);
            $table->text('entry_requirements')->nullable();
            $table->string('academic_qualification')->nullable();
            $table->text('minimum_grades')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programmes');
    }
};
