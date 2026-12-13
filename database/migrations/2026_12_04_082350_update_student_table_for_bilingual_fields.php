<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student', function (Blueprint $table) {
            if (Schema::hasColumn('student', 'pob') && ! Schema::hasColumn('student', 'pob_kh')) {
                $table->renameColumn('pob', 'pob_kh');
            }
            if (Schema::hasColumn('student', 'father_name') && ! Schema::hasColumn('student', 'father_name_kh')) {
                $table->renameColumn('father_name', 'father_name_kh');
            }
            if (Schema::hasColumn('student', 'mother_name') && ! Schema::hasColumn('student', 'mother_name_kh')) {
                $table->renameColumn('mother_name', 'mother_name_kh');
            }
            if (Schema::hasColumn('student', 'address') && ! Schema::hasColumn('student', 'address_kh')) {
                $table->renameColumn('address', 'address_kh');
            }
        });

        Schema::table('student', function (Blueprint $table) {
            if (! Schema::hasColumn('student', 'pob_arab')) {
                $table->string('pob_arab')->nullable()->after('pob_kh');
            }
            if (! Schema::hasColumn('student', 'father_name_arab')) {
                $table->string('father_name_arab')->nullable()->after('father_name_kh');
            }
            if (! Schema::hasColumn('student', 'mother_name_arab')) {
                $table->string('mother_name_arab')->nullable()->after('mother_name_kh');
            }
            if (! Schema::hasColumn('student', 'address_arab')) {
                $table->text('address_arab')->nullable()->after('address_kh');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student', function (Blueprint $table) {
            $arabColumns = array_filter([
                'pob_arab',
                'father_name_arab',
                'mother_name_arab',
                'address_arab',
            ], fn (string $column) => Schema::hasColumn('student', $column));

            if ($arabColumns !== []) {
                $table->dropColumn(array_values($arabColumns));
            }
        });

        Schema::table('student', function (Blueprint $table) {
            if (Schema::hasColumn('student', 'pob_kh') && ! Schema::hasColumn('student', 'pob')) {
                $table->renameColumn('pob_kh', 'pob');
            }
            if (Schema::hasColumn('student', 'father_name_kh') && ! Schema::hasColumn('student', 'father_name')) {
                $table->renameColumn('father_name_kh', 'father_name');
            }
            if (Schema::hasColumn('student', 'mother_name_kh') && ! Schema::hasColumn('student', 'mother_name')) {
                $table->renameColumn('mother_name_kh', 'mother_name');
            }
            if (Schema::hasColumn('student', 'address_kh') && ! Schema::hasColumn('student', 'address')) {
                $table->renameColumn('address_kh', 'address');
            }
        });
    }
};
