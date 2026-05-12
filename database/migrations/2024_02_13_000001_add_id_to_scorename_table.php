<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdToScorenameTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 添加主键列
        Schema::table('scorename', function (Blueprint $table) {
            $table->id()->first(); // 添加 id 作为主键，并放在第一位
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scorename', function (Blueprint $table) {
            $table->dropColumn('id');
        });
    }
}