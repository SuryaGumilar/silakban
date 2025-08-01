<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ekspor Rekap Per Kelompok {{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .kelompok-header { background-color: #e9ecef; font-weight: bold; padding: 10px; margin: 20px 0 10px 0; }
        .download-info { margin-bottom: 15px; font-size: 9px; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="download-info">
        Data diunduh pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
    
    <h2 style="text-align: center;">REKAP LAPORAN PER KELOMPOK - TAHUN {{ $tahun }}</h2>
    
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
            <strong>Tahun:</strong> {{ $detail->tahun_anggaran }} | 
            <strong>Jenis Ternak:</strong> {{ ucfirst(str_replace('_', ' ', $detail->jenis_ternak)) }}
            <br>
            <strong>Populasi Awal:</strong> {{ $detail->total_populasi_awal }}
            @if($detail->jenis_ternak !== 'unggas_petelur')
                ({{ $detail->populasi_awal_jantan }}/{{ $detail->populasi_awal_betina }})
            @endif
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Tgl Laporan</th>
                    <th>Tgl Kejadian</th>
                    <th colspan="4">Laporan Perkembangan</th>
                    <th colspan="2">Populasi Saat Ini</th>
                    <th>Pelapor</th>
                    <th>Keterangan</th>
                    <th>Divalidasi Oleh</th>
                    <th>Catatan</th>
                </tr>
                <tr>
                    <th></th>
                    <th></th>
                    @if($detail->jenis_ternak === 'unggas_petelur')
                        <th>Produksi Telur</th>
                    @else
                        <th>Lahir</th>
                    @endif
                    <th>Mati</th>
                    <th>Dijual</th>
                    <th>Hilang</th>
                    @if($detail->jenis_ternak === 'unggas_petelur')
                        <th>Total Populasi</th>
                        <th>Total Produksi</th>
                    @else
                        <th>Total</th>
                        <th>J/B</th>
                    @endif
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($kelompokData['laporan'] as $laporan)
                <tr>
                    <td>{{ $laporan->tgl_laporan }}</td>
                    <td>{{ $laporan->tgl_kejadian }}</td>
                    
                    @if($detail->jenis_ternak === 'unggas_petelur')
                        <td>{{ $laporan->jenis_laporan === 'lahir' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                    @else
                        <td>{{ $laporan->jenis_laporan === 'lahir' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                    @endif
                    
                    <td>{{ $laporan->jenis_laporan === 'mati' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                    <td>{{ $laporan->jenis_laporan === 'dijual' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                    <td>{{ $laporan->jenis_laporan === 'hilang' ? ($laporan->jantan + $laporan->betina) : '-' }}</td>
                    
                    <td>{{ $detail->total_populasi_akhir }}</td>
                    @if($detail->jenis_ternak === 'unggas_petelur')
                        <td>{{ $detail->populasi_akhir_jantan }}</td>
                    @else
                        <td>{{ $detail->populasi_akhir_jantan }}/{{ $detail->populasi_akhir_betina }}</td>
                    @endif
                    
                    <td>{{ $laporan->peternak->pengguna->nama ?? '' }}</td>
                    <td>{{ $laporan->keterangan }}</td>
                    <td>{{ $laporan->pengguna->nama ?? '' }}</td>
                    <td>{{ $laporan->catatan_petugas }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>