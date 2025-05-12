<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCbitemsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cbitems', function (Blueprint $table) {
            $table->id(); // id (主キー)
            $table->string('cb_text', 1000)->default(''); // テキスト（最大1000文字、null不可、初期値''）
            $table->integer('use_count')->default(0); // 上限100000くらいの型（intでOK）、null不可、初期値0
            $table->smallInteger('disp_order')->default(0); // 上限10000くらいの型（smallintでOK）、初期値0
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at（論理削除）
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cbitems');
    }
}
