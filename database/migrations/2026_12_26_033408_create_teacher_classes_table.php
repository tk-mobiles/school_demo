<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_classes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('schoolclass_id');

            $table->foreign('schoolclass_id')
                ->references('schoolclass_id')
                ->on('schoolclass')
                ->cascadeOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['teacher_id', 'schoolclass_id', 'academic_year_id'],
                'teacher_class_year_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_classes');
    }
};