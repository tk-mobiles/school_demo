<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_levels', function (Blueprint $table) {

            $table->id('classlevel_id');

            // Primary / Lower Secondary / Upper Secondary
            $table->string('level_name', 100)->unique();

            // Grade range
            $table->unsignedTinyInteger('grade_start');
            $table->unsignedTinyInteger('grade_end');

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_levels');
    }
};