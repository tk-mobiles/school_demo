<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_classes', function (Blueprint $table) {
            $table->id('student_class_id');

            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('class_id');

            $table->foreign('student_id')
                ->references('id')
                ->on('student')
                ->cascadeOnDelete();

            $table->foreign('class_id')
                ->references('class_id')
                ->on('class')
                ->restrictOnDelete();

            $table->unique(
                ['student_id', 'class_id'],
                'student_class_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_classes');
    }
};