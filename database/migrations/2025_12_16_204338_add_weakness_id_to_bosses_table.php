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
        Schema::table('bosses', function (Blueprint $table) {
            $table->unsignedBigInteger('weakness_id');
            $table->foreign('weakness_id')->references('id')->on('weaknesses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bosses', function (Blueprint $table) {
            $table->dropForeign(['weakness_id']);
            $table->dropColumn('weakness_id');
        });
    }
};
