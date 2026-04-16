<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('default_amount', 12, 2);
            $table->enum('frequency', ['ONCE', 'PER_SEMESTER', 'ANNUAL']);
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_items');
    }
};
