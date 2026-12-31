<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waste_deposits', function (Blueprint $table) {
            $table->string('waste_type')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('waste_deposits', function (Blueprint $table) {
            $table->dropColumn('waste_type');
        });
    }
};
