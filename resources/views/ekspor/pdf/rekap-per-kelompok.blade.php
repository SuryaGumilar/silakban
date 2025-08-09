<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ekspor Rekap Per Kelompok {{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
        th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .kelompok-header { background-color: #e9ecef; font-weight: bold; padding: 10px; }
        .download-info { margin-bottom: 15px; font-size: 9px; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="download-info">
        Data diunduh pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
    
    <h2 style="text-align: center;">REKAP LAPORAN PER KELOMPOK - TAHUN ANGGARAN {{ $tahun }}</h2>
    
    @foreach($data as $index => $kelompokData)
        @if($index > 0)
        <div class="page-break"></div>
        @endif
        
        @php
            $kelompok = $kelompokData['kelompok'];
            $detail = $kelompokData['details']->first();
        @endphp
        
        <div class="kelompok-header">
            <strong>Kelompok:</strong> {{ $kelompok->nama_kelompok }} | 
            <strong>Tahun Anggaran:</strong> {{ $detail->tahun_anggaran }} | 
            <strong>Jenis Ternak:</strong> {{ ucfirst(str_replace('_', ' ', $detail->jenis_ternak)) }}
            <br>
            <strong>Populasi Awal:</strong> {{ $detail->total_populasi_awal }}
            @if($detail->jenis_ternak !== 'unggas_petelur')
                ({{ $detail->populasi_awal_jantan }}/{{ $detail->populasi_awal_betina }})
            @endif
        </div>
        
        @if($detail->jenis_ternak === 'unggas_petelur')
            {{-- Layout untuk Unggas Petelur --}}
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">Tgl Laporan</th>
                        <th rowspan="2">Tgl Kejadian</th>
                        <th colspan="4">Laporan Perkembangan</th>
                        <th colspan="2">Populasi Saat Ini</th>
                        <th rowspan="2">Pelapor</th>
                        <th rowspan="2">Keterangan</th>
                        <th rowspan="2">Divalidasi Oleh</th>
                        <th rowspan="2">Catatan Petugas</th>
                    </tr>
                    <tr>
                        <th>Produksi Telur</th>
                        <th>Mati</th>
                        <th>Dijual</th>
                        <th>Hilang</th>
                        <th>Total Populasi (Ekor)</th>
                        <th>Total Produksi Telur (Butir)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelompokData['laporan'] as $laporan)
                    <tr>
                        <td>{{ $laporan->created_at }}</td>
                        <td>{{ $laporan->tgl_kejadian }}</td>
                        <td>{{ $laporan->jenis_laporan === 'lahir' ? ($laporan->jantan) : '-' }}</td>
                        <td>{{ $laporan->jenis_laporan === 'mati' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->jenis_laporan === 'dijual' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->jenis_laporan === 'hilang' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->populasi_akhir_betina }}</td>
                        <td>{{ $laporan->populasi_akhir_jantan }}</td>
                        <td>{{ $laporan->peternak->pengguna->nama ?? '' }}</td>
                        <td>{{ $laporan->keterangan }}</td>
                        <td>{{ $laporan->pengguna->nama ?? '' }}</td>
                        <td>{{ $laporan->catatan_petugas }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            {{-- Layout untuk Ternak Lainnya (Non-Unggas Petelur) --}}
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">Tgl Laporan</th>
                        <th rowspan="2">Tgl Kejadian</th>
                        <th colspan="4">Laporan Perkembangan</th>
                        <th colspan="2">Populasi Saat Ini</th>
                        <th rowspan="2">Pelapor</th>
                        <th rowspan="2">Keterangan</th>
                        <th rowspan="2">Divalidasi Oleh</th>
                        <th rowspan="2">Catatan Petugas</th>
                    </tr>
                    <tr>
                        <th>Lahir</th>
                        <th>Mati</th>
                        <th>Dijual</th>
                        <th>Hilang</th>
                        <th>Jantan/Betina</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelompokData['laporan'] as $laporan)
                    <tr>
                        <td>{{ $laporan->created_at }}</td>
                        <td>{{ $laporan->tgl_kejadian }}</td>
                        <td>{{ $laporan->jenis_laporan === 'lahir' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->jenis_laporan === 'mati' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->jenis_laporan === 'dijual' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->jenis_laporan === 'hilang' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                        <td>{{ $laporan->populasi_akhir_jantan }}/{{ $laporan->populasi_akhir_betina }}</td>
                        <td>{{ $laporan->total_populasi_akhir }}</td>
                        <td>{{ $laporan->peternak->pengguna->nama ?? '' }}</td>
                        <td>{{ $laporan->keterangan }}</td>
                        <td>{{ $laporan->pengguna->nama ?? '' }}</td>
                        <td>{{ $laporan->catatan_petugas }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach
</body>
</html>