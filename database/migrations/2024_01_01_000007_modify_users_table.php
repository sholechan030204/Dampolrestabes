<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('polsek_id')->nullable()->after('id');
            $table->string('image')->nullable()->after('name');
            $table->string('phone')->after('email');
            
            $table->foreign('polsek_id')->references('id')->on('polseks')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['polsek_id']);
            $table->dropColumn(['polsek_id', 'image', 'phone']);
        });
    }
};