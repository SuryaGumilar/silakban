<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailBantuanTable extends Migration
{
    public function up()
    {
        Schema::create('detail_bantuan', function (Blueprint $table) {
            $table->id('id_detail_bantuan');
            $table->foreignId('id_kelompok')->constrained('kelompok', 'id_kelompok')->onDelete('cascade');
            $table->year('tahun_anggaran');
            $table->string('sumber_dana');
            $table->string('nomor_proposal')->nullable();
            $table->date('tgl_proposal')->nullable();
            $table->string('nphd')->nullable();
            $table->string('nomor_nphd')->nullable();
            $table->string('nomor_ba_serah_terima')->nullable();
            $table->date('tgl_ba_serah_terima')->nullable();
            $table->enum('jenis_ternak', ['sapi', 'sapi_perah', 'kerbau', 'domba', 'kambing', 'unggas_petelur']);
            $table->integer('populasi_awal_jantan')->default(0);
            $table->integer('populasi_awal_betina')->default(0);
            $table->integer('total_populasi_awal')->default(0);
            $table->integer('populasi_akhir_jantan')->default(0);
            $table->integer('populasi_akhir_betina')->default(0);
            $table->integer('total_populasi_akhir')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_bantuan');
    }
}