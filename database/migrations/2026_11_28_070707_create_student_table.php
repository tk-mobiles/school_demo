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
        Schema::create('student', function (Blueprint $table) {
            $table->id();

            $table->string('student_code', 50)->unique();
            $table->string('name_kh');
            $table->string('name_arab')->nullable();

            $table->date('dob')->nullable();
            $table->string('pob')->nullable();
            $table->string('phone', 20)->nullable();

            // Foreign Keys
            $table->unsignedBigInteger('student_type_id');
            $table->unsignedBigInteger('student_stay_id');

            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->text('address')->nullable();
            $table->string('image')->nullable();

            // Relationships
            $table->foreign('student_type_id')
                ->references('student_type_id')
                ->on('student_types')
                ->restrictOnDelete();

            $table->foreign('student_stay_id')
                ->references('student_stay_id')
                ->on('student_stays')
                ->restrictOnDelete();

            // Timestamps
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student');
    }
};