<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id('subject_id');

            $table->string('subject_name');
            $table->foreignId('class_type_id')
                ->constrained('class_types', 'class_type_id')
                ->restrictOnDelete();

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->unique(
                ['subject_name', 'class_type_id'],
                'subjects_name_type_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
