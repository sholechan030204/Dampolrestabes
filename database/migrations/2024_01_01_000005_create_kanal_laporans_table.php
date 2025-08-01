<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        Schema::create('kanal_laporans', function (Blueprint $table) {
            $table->id();
            $table->string('kanal_laporan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kanal_laporans');
    }
};