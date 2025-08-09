<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ekspor Rekap Semua Kelompok {{ $tahun }}</title>
    <style>
        @page {
            margin-left: 15px;
            margin-right: 15px;
            margin-bottom: 5px;
        }

        body {
            margin: 15;
            padding: 0;
        }
        body { font-family: Arial, sans-serif; font-size: 11px; }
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
        <h2>REKAP LAPORAN SEMUA KELOMPOK - TAHUN ANGGARAN {{ $tahun }}</h2>
    </div>
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Kelompok</th>
                <th rowspan="2">Alamat</th>
                <th rowspan="2">Jenis Ternak</th>
                <th colspan="3">Populasi Awal</th>
                <th colspan="4">Angka Perkembangan Populasi</th>
                <th colspan="3">Populasi Saat Ini</th>
                <th rowspan="2">Total Produksi Telur</th>
            </tr>
            <tr>
                <th>Jantan</th>
                <th>Betina</th>
                <th>Total</th>
                <th>Lahir</th>
                <th>Mati</th>
                <th>Hilang</th>
                <th>Dijual</th>
                <th>Jantan</th>
                <th>Betina</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $item['nama_kelompok'] }}</td>
                <td class="text-left">{{ $item['alamat'] }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item['jenis_ternak'])) }}</td>
                <td>
                    @if($item['jenis_ternak'] === 'unggas_petelur')
                        -
                    @else
                        {{ $item['populasi_awal_jantan'] }}
                    @endif
                </td>
                <td class="text-left">{{ $item['populasi_awal_betina'] }}</td>
                <td class="text-left">{{ $item['total_populasi_awal'] }}</td>
                <td>
                    @if($item['jenis_ternak'] === 'unggas_petelur')
                        -
                    @else
                        {{ $item['lahir'] }}
                    @endif
                </td>
                <td>{{ $item['mati'] }}</td>
                <td>{{ $item['hilang'] }}</td>
                <td>{{ $item['dijual'] }}</td>
                <td>
                    @if($item['jenis_ternak'] === 'unggas_petelur')
                        -
                    @else
                        {{ $item['populasi_akhir_jantan'] }}
                    @endif
                </td>
                <td class="text-left">{{ $item['populasi_akhir_betina'] }}</td>
                <td class="text-left">{{ $item['total_populasi_akhir'] }}</td>
                <td>
                    @if($item['jenis_ternak'] === 'unggas_petelur')
                        {{ $item['produksi_telur'] }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>