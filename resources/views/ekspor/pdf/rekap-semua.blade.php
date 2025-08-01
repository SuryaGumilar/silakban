<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ekspor Rekap Semua Kelompok {{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .text-left { text-align: left; }
        .header { text-align: center; margin-bottom: 20px; }
        .download-info { margin-bottom: 15px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="download-info">
        Data diunduh pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
    
    <div class="header">
        <h2>REKAP LAPORAN SEMUA KELOMPOK - TAHUN {{ $tahun }}</h2>
    </div>
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Kelompok</th>
                <th rowspan="2">Tahun</th>
                <th rowspan="2">Jenis Ternak</th>
                <th colspan="2">Populasi Awal</th>
                <th colspan="4">Perkembangan</th>
                <th colspan="2">Populasi Saat Ini</th>
            </tr>
            <tr>
                <th>Total</th>
                <th>J/B</th>
                <th>Lahir/Produksi</th>
                <th>Mati</th>
                <th>Hilang</th>
                <th>Dijual</th>
                <th>Total</th>
                <th>J/B/Produksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $item['nama_kelompok'] }}</td>
                <td>{{ $item['tahun_anggaran'] }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item['jenis_ternak'])) }}</td>
                <td>{{ $item['populasi_awal_total'] }}</td>
                <td>
                    @if($item['jenis_ternak'] === 'unggas_petelur')
                        -
                    @else
                        {{ $item['populasi_awal_jantan'] }}/{{ $item['populasi_awal_betina'] }}
                    @endif
                </td>
                <td>{{ $item['lahir'] }}</td>
                <td>{{ $item['mati'] }}</td>
                <td>{{ $item['hilang'] }}</td>
                <td>{{ $item['dijual'] }}</td>
                <td>{{ $item['populasi_akhir_total'] }}</td>
                <td>
                    @if($item['jenis_ternak'] === 'unggas_petelur')
                        Produksi: {{ $item['populasi_akhir_jantan'] }}
                    @else
                        {{ $item['populasi_akhir_jantan'] }}/{{ $item['populasi_akhir_betina'] }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>