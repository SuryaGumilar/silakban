<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporanTable extends Migration
{
    public function up()
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('id_detail_bantuan')->constrained('detail_bantuan', 'id_detail_bantuan')->onDelete('cascade');
            $table->enum('jenis_laporan', ['lahir', 'mati', 'hilang', 'dijual']);
            $table->text('keterangan')->nullable();
            $table->date('tgl_laporan');
            $table->date('tgl_kejadian');
            $table->integer('jantan')->default(0);
            $table->integer('betina')->default(0);
            $table->foreignId('id_peternak')->constrained('peternak', 'id_peternak')->onDelete('cascade');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->onDelete('cascade');
            $table->string('foto_laporan')->nullable();
            $table->string('foto_monitoring')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporan');
    }
}