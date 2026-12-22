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

            $table->foreignId('student_class_id')
                ->constrained('student_classes', 'student_class_id')
                ->cascadeOnDelete();

            $table->foreignId('sub_subject_id')
                ->constrained('sub_subjects', 'sub_subject_id')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('score_month');

            $table->decimal('score', 5, 2);

            $table->timestamps();

            $table->unique(
                ['student_class_id', 'sub_subject_id', 'score_month'],
                'scores_student_sub_month_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
