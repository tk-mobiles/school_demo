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
        Schema::create('student_fees', function (Blueprint $table) {
            $table->id('student_fee_id');

            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('fee_id');

            // ចំនួនថ្លៃសិក្សាដើម
            $table->decimal('fee_amount', 10, 2);

            // ចំនួនបញ្ចុះតម្លៃ
            $table->decimal('discount_amount', 10, 2)->default(0);

            // ចំនួនប្រាក់ចុងក្រោយត្រូវបង់
            $table->decimal('final_amount', 10, 2);

            $table->timestamps();

            $table->foreign('student_id')
                ->references('id')
                ->on('student')
                ->cascadeOnDelete();

            $table->foreign('fee_id')
                ->references('fee_id')
                ->on('fees')
                ->restrictOnDelete();

            $table->unique(
                ['student_id', 'fee_id'],
                'student_fees_student_fee_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fees');
    }
};
