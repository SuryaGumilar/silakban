<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ekspor Data Kelompok {{ $tahun }}</title>
    <style>
        @page {
            margin-left: 5px;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        body {
            margin: 0;
            padding: 0;
        }
        body { font-family: Arial, sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .header { text-align: center; margin-bottom: 20px; }
        .download-info { margin-bottom: 15px; font-size: 9px; }
    </style>
</head>
<body>
    <div class="download-info">
        Data diunduh pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
    
    <div class="header">
        <h2>DATA KELOMPOK PETERNAK - TAHUN ANGGARAN {{ $tahun }}</h2>
    </div>
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Kelompok</th>
                <th rowspan="2">Alamat</th>
                <th rowspan="2">Desa</th>
                <th rowspan="2">Kecamatan</th>
                <th rowspan="2">SK Pembentukan</th>
                <th rowspan="2">Tgl Pembentukan</th>
                <th rowspan="2">Ketua</th>
                <th rowspan="2">Sekretaris</th>
                <th rowspan="2">Bendahara</th>
                @for($i = 1; $i <= 10; $i++)
                <th rowspan="2">Ang {{ $i }}</th>
                @endfor
                <th colspan="15">Detail Bantuan</th>
            </tr>
            <tr>
                <th>Sumber Dana</th>
                <th>No Proposal</th>
                <th>Tgl Proposal</th>
                <th>NPHD</th>
                <th>No NPHD</th>
                <th>No BA</th>
                <th>Tgl BA</th>
                <th>Jenis Ternak</th>
                <th>Pop Awal J</th>
                <th>Pop Awal B</th>
                <th>Total Awal</th>
                <th>Pop Akhir J</th>
                <th>Pop Akhir B</th>
                <th>Total Akhir</th>
                <th>Prod Telur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $kelompok)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $kelompok->nama_kelompok }}</td>
                <td>{{ $kelompok->alamat }}</td>
                <td>{{ $kelompok->desa }}</td>
                <td>{{ $kelompok->kecamatan }}</td>
                <td>{{ $kelompok->sk_pembentukan }}</td>
                <td>{{ $kelompok->tgl_pembentukan }}</td>
                <td>{{ $kelompok->ketua }}</td>
                <td>{{ $kelompok->sekretaris }}</td>
                <td>{{ $kelompok->bendahara }}</td>
                @foreach($kelompok->anggotaKelompok as $anggota)
                <td>{{ $anggota->nama_anggota }}</td>
                @endforeach
                
                @for($i = count($kelompok->anggotaKelompok); $i < 10; $i++)
                <td></td>
                @endfor
                @php $detail = $kelompok->detailBantuan->first(); @endphp
                @if($detail)
                <td>{{ $detail->sumber_dana }}</td>
                <td>{{ $detail->nomor_proposal }}</td>
                <td>{{ $detail->tgl_proposal }}</td>
                <td>{{ $detail->nphd }}</td>
                <td>{{ $detail->nomor_nphd }}</td>
                <td>{{ $detail->nomor_ba_serah_terima }}</td>
                <td>{{ $detail->tgl_ba_serah_terima }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $detail->jenis_ternak)) }}</td>
                <td>{{ $detail->populasi_awal_jantan }}</td>
                <td>{{ $detail->populasi_awal_betina }}</td>
                <td>{{ $detail->total_populasi_awal }}</td>
                <td>{{  $kelompok->pop_akhir_j }}</td>
                <td>{{ $kelompok->pop_akhir_b }}</td>
                <td>{{ $kelompok->total_akhir }}</td>
                <td>{{ $kelompok->prod_telur }}</td>
                @else
                @for($i = 0; $i < 15; $i++)<td></td>@endfor
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>