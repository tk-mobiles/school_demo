<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id('score_id');

            $table->foreignId('student_id')
                ->constrained('student', 'id')
                ->cascadeOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects', 'subject_id')
                ->restrictOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years', 'academic_year_id')
                ->restrictOnDelete();

            $table->decimal('score', 8, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['student_id', 'subject_id', 'academic_year_id'],
                'scores_student_subject_year_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
