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
        Schema::create('meals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('protocol_id')->constrained('protocols')->cascadeOnDelete();
            $table->unsignedSmallInteger('order')->default(0);

            $table->boolean('is_substitute')->default(false);

            $table->string('title', 50);
            $table->string('description', 200)->nullable();
            $table->time('time');
            $table->boolean('skipped')->default(false);

            $table->string('justification', 200)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
