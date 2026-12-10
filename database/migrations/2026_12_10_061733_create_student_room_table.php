<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_room', function (Blueprint $table) {
            $table->bigIncrements('student_room_id');

            $table->unsignedBigInteger('student_class_id');
            $table->unsignedBigInteger('room_id');

            // One room assignment per student-class record
            $table->unique('student_class_id');

            $table->foreign('student_class_id')
                ->references('student_class_id')
                ->on('student_classes')
                ->cascadeOnDelete();

            $table->foreign('room_id')
                ->references('room_id')
                ->on('rooms')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('room_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_room');
    }
};