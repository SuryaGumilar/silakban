<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Tambahkan kolom ke tabel laporan
        Schema::table('laporan', function (Blueprint $table) {
            $table->unsignedInteger('populasi_akhir_jantan')->default(0)->after('betina');
            $table->unsignedInteger('populasi_akhir_betina')->default(0)->after('populasi_akhir_jantan');
            $table->unsignedInteger('total_populasi_akhir')->default(0)->after('populasi_akhir_betina');
        });

        // Opsional: Hapus kolom dari tabel detail_bantuan
        Schema::table('detail_bantuan', function (Blueprint $table) {
            $table->dropColumn([
                'populasi_akhir_jantan',
                'populasi_akhir_betina',
                'total_populasi_akhir'
            ]);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            //
        });
    }
};
