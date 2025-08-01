<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_laporan_id');
            $table->unsignedBigInteger('kanal_laporan_id');
            $table->unsignedBigInteger('wilayah_id');
            $table->unsignedBigInteger('user_id');
            $table->string('nama_pelapor');
            $table->string('phone');
            $table->text('detail_laporan');
            $table->string('documentasi')->nullable();
            $table->timestamps();
            
            $table->foreign('category_laporan_id')->references('id')->on('kategori_laporans');
            $table->foreign('kanal_laporan_id')->references('id')->on('kanal_laporans');
            $table->foreign('wilayah_id')->references('id')->on('wilayahs');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporans');
    }
};