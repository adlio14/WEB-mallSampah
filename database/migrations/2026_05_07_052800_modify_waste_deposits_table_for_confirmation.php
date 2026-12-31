<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waste_deposits', function (Blueprint $table) {
            $table->foreignId('admin_id')->nullable()->change();
            $table->integer('points_awarded')->default(0)->change();
            $table->string('status')->default('pending')->after('points_awarded');
        });
    }

    public function down(): void
    {
        Schema::table('waste_deposits', function (Blueprint $table) {
            $table->foreignId('admin_id')->nullable(false)->change();
            $table->integer('points_awarded')->default(null)->change();
            $table->dropColumn('status');
        });
    }
};
