<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeternakTable extends Migration
{
    public function up()
    {
        Schema::create('peternak', function (Blueprint $table) {
            $table->id('id_peternak');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->onDelete('cascade');
            $table->foreignId('id_kelompok')->constrained('kelompok', 'id_kelompok')->onDelete('cascade');
            $table->enum('jabatan', ['ketua', 'sekretaris', 'bendahara']);
            $table->string('foto_ktp')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('peternak');
    }
}