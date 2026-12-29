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
        Schema::create('circumferences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('physical_evaluation_id')->unique()->constrained('physical_evaluations')->onDelete('cascade');

            $table->float('circ_neck_cm')->nullable();
            $table->float('circ_chest_cm')->nullable();
            $table->float('circ_waist_cm')->nullable();
            $table->float('circ_abdomen_cm')->nullable();
            $table->float('circ_hip_cm')->nullable();
            $table->float('circ_arm_cm')->nullable();
            $table->float('circ_thigh_cm')->nullable();
            $table->float('circ_calf_cm')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('circumferences');
    }
};
