<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdToCbitemsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cbitems', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                  ->default(0)
                  ->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cbitems', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
}
