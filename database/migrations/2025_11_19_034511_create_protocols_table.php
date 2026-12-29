<?php

use App\Enums\ObjectivesEnum;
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
        Schema::create('protocols', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();

            $table->foreignId('nutritionist_id')->nullable()->constrained('nutritionists')->nullOnDelete();

            $table->string('title');

            $table->date('start_date');
            $table->date('end_date');

            $table->integer('objective')->default(ObjectivesEnum::WeightLoss);

            $table->text('message')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocols');
    }
};
