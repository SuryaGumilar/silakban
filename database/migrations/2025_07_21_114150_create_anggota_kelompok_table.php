<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnggotaKelompokTable extends Migration
{
    public function up()
    {
        Schema::create('anggota_kelompok', function (Blueprint $table) {
            $table->id('id_anggota_kelompok');
            $table->foreignId('id_kelompok')->constrained('kelompok', 'id_kelompok')->onDelete('cascade');
            $table->string('nama_anggota');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('anggota_kelompok');
    }
}