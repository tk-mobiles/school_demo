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
        Schema::create('payment', function (Blueprint $table) {
            $table->id('payment_id');

            $table->unsignedBigInteger('student_fee_id');

            $table->decimal('amount', 10, 2);
            $table->date('payment_date');

            $table->string('payer_name')->nullable();
            $table->string('payment_method')->nullable();
            $table->text('note')->nullable();

            $table->timestamps();

            $table->foreign('student_fee_id')
                ->references('student_fee_id')
                ->on('student_fees')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment');
    }
};
