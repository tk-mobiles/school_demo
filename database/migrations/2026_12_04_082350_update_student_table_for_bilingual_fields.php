<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student', function (Blueprint $table) {

            // Rename old Khmer fields
            $table->renameColumn('pob', 'pob_kh');
            $table->renameColumn('father_name', 'father_name_kh');
            $table->renameColumn('mother_name', 'mother_name_kh');
            $table->renameColumn('address', 'address_kh');

        });

        Schema::table('student', function (Blueprint $table) {

            // Add Arabic fields
            $table->string('pob_arab')->nullable()->after('pob_kh');

            $table->string('father_name_arab')
                ->nullable()->after('father_name_kh');

            $table->string('mother_name_arab')
                ->nullable()->after('mother_name_kh');

            $table->text('address_arab')
                ->nullable()->after('address_kh');

        });
    }

    public function down(): void
    {
        Schema::table('student', function (Blueprint $table) {

            // Remove Arabic fields
            $table->dropColumn([
                'pob_arab',
                'father_name_arab',
                'mother_name_arab',
                'address_arab',
            ]);

        });

        Schema::table('student', function (Blueprint $table) {

            // Restore old column names
            $table->renameColumn('pob_kh', 'pob');
            $table->renameColumn('father_name_kh', 'father_name');
            $table->renameColumn('mother_name_kh', 'mother_name');
            $table->renameColumn('address_kh', 'address');

        });
    }
};
