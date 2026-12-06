<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees', function (Blueprint $table) {

            $table->id('fee_id');

            // Academic Year
            $table->unsignedBigInteger('academic_year_id');

            // Student Type
            $table->unsignedBigInteger('student_type_id');

            // Student Stay
            $table->unsignedBigInteger('student_stay_id');

            // Class Level
            $table->unsignedBigInteger('classlevel_id');

            // Tuition Fee Amount
            $table->decimal('amount', 10, 2);

            // Status
            $table->boolean('status')->default(true);

            $table->timestamps();

            // Foreign Keys
            $table->foreign('academic_year_id')
                ->references('academic_year_id')
                ->on('academic_years')
                ->restrictOnDelete();

            $table->foreign('student_type_id')
                ->references('student_type_id')
                ->on('student_types')
                ->restrictOnDelete();

            $table->foreign('student_stay_id')
                ->references('student_stay_id')
                ->on('student_stays')
                ->restrictOnDelete();

            $table->foreign('classlevel_id')
                ->references('classlevel_id')
                ->on('class_levels')
                ->restrictOnDelete();

            // Prevent duplicate fee settings
            $table->unique(
                [
                    'academic_year_id',
                    'student_type_id',
                    'student_stay_id',
                    'classlevel_id',
                ],
                'fees_year_type_stay_level_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};
