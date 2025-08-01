@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container-fluid py-4">
    <!-- Chart Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tren Perkembangan Ternak</h5>
                </div>
                <div class="card-body">
                    <!-- Filter Controls -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Ternak</label>
                            <select name="jenis_ternak" class="form-select">
                                @foreach($jenisTermak as $key => $value)
                                    <option value="{{ $key }}" {{ $selectedJenisTernak == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-select">
                                @foreach($tahunList as $tahun)
                                    <option value="{{ $tahun }}" {{ $selectedTahun == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-success d-block">Tampilkan</button>
                        </div>
                        <!-- Hidden inputs untuk filter tabel -->
                        <input type="hidden" name="kelompok" value="{{ $selectedKelompok }}">
                        <input type="hidden" name="periode" value="{{ $selectedPeriode }}">
                    </form>

                    <!-- Chart Container -->
                    <div class="chart-container" style="height: 400px;">
                        <canvas id="populationChart"></canvas>
                    </div>

                    <!-- Legend untuk chart "Semua" -->
                    @if($selectedJenisTernak === 'semua')
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                <div class="d-flex align-items-center"><div class="legend-color" style="background: #FF6384;"></div><small>Sapi</small></div>
                                <div class="d-flex align-items-center"><div class="legend-color" style="background: #36A2EB;"></div><small>Sapi Perah</small></div>
                                <div class="d-flex align-items-center"><div class="legend-color" style="background: #FFCE56;"></div><small>Kerbau</small></div>
                                <div class="d-flex align-items-center"><div class="legend-color" style="background: #4BC0C0;"></div><small>Domba</small></div>
                                <div class="d-flex align-items-center"><div class="legend-color" style="background: #9966FF;"></div><small>Kambing</small></div>
                                <div class="d-flex align-items-center"><div class="legend-color" style="background: #FF9F40;"></div><small>Unggas Petelur</small></div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <p class="text-muted text-center mt-3 mb-0">
                        <small>Data perubahan populasi mulai dicatat sejak Agustus 2025</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Laporan Peternak</h5>
                </div>
                <div class="card-body">
                    <!-- Filter Controls -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Kelompok</label>
                            <select name="kelompok" class="form-select">
                                <option value="semua" {{ $selectedKelompok == 'semua' ? 'selected' : '' }}>
                                    Semua Kelompok
                                </option>
                                @foreach($kelompokList as $kelompok)
                                    <option value="{{ $kelompok->id_kelompok }}" {{ $selectedKelompok == $kelompok->id_kelompok ? 'selected' : '' }}>
                                        {{ $kelompok->nama_kelompok }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Periode</label>
                            <select name="periode" class="form-select">
                                <option value="terbaru" {{ $selectedPeriode == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                <option value="7_hari" {{ $selectedPeriode == '7_hari' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                <option value="1_bulan" {{ $selectedPeriode == '1_bulan' ? 'selected' : '' }}>1 Bulan Terakhir</option>
                                <option value="2_bulan" {{ $selectedPeriode == '2_bulan' ? 'selected' : '' }}>2 Bulan Terakhir</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-success d-block">Tampilkan</button>
                        </div>
                        <!-- Hidden inputs untuk filter chart -->
                        <input type="hidden" name="jenis_ternak" value="{{ $selectedJenisTernak }}">
                        <input type="hidden" name="tahun" value="{{ $selectedTahun }}">
                    </form>

                    <!-- Table -->
                    @if($laporanData->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Kelompok</th>
                                    <th>Tgl Laporan</th>
                                    <th>Tgl Kejadian</th>
                                    <th>Jenis Ternak</th>
                                    <th>Perkembangan</th>
                                    <th>Populasi Saat Ini</th>
                                    <th>Divalidasi oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanData as $laporan)
                                <tr style="cursor: pointer;" onclick="window.location.href=''">
                                {{-- <tr style="cursor: pointer;" onclick="window.location.href='{{ route('petugas.validasi-laporan', $laporan->id_laporan) }}'"> --}}
                                    <td>{{ $laporan->nama_kelompok }}</td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tgl_laporan)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tgl_kejadian)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $laporan->jenis_ternak)) }}</span>
                                    </td>
                                    <td>
                                        <div class="row g-1">
                                            @php
                                                $perkembangan = [
                                                    'lahir' => $laporan->jenis_laporan == 'lahir' ? ($laporan->jantan + $laporan->betina) : 0,
                                                    'mati' => $laporan->jenis_laporan == 'mati' ? ($laporan->jantan + $laporan->betina) : 0,
                                                    'hilang' => $laporan->jenis_laporan == 'hilang' ? ($laporan->jantan + $laporan->betina) : 0,
                                                    'dijual' => $laporan->jenis_laporan == 'dijual' ? ($laporan->jantan + $laporan->betina) : 0,
                                                    'produksi_telur' => ($laporan->jenis_ternak == 'unggas_petelur' && $laporan->jenis_laporan == 'lahir') ? $laporan->jantan : 0
                                                ];
                                            @endphp
                                            <div class="col-6 col-md-2"><small>L: {{ $perkembangan['lahir'] }}</small></div>
                                            <div class="col-6 col-md-2"><small>M: {{ $perkembangan['mati'] }}</small></div>
                                            <div class="col-6 col-md-2"><small>H: {{ $perkembangan['hilang'] }}</small></div>
                                            <div class="col-6 col-md-2"><small>J: {{ $perkembangan['dijual'] }}</small></div>
                                            @if($laporan->jenis_ternak == 'unggas_petelur')
                                            <div class="col-12 col-md-4"><small>PT: {{ $perkembangan['produksi_telur'] }}</small></div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $populasi = $laporan->detailBantuan->total_populasi_akhir ?? 0;
                                            $jantan = $laporan->detailBantuan->populasi_akhir_jantan ?? 0;
                                            $betina = $laporan->detailBantuan->populasi_akhir_betina ?? 0;
                                        @endphp
                                        <div>{{ $populasi }}</div>
                                        @if($laporan->jenis_ternak !== 'unggas_petelur')
                                        <small class="text-muted">{{ $jantan }}/{{ $betina }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $laporan->petugasValidasi->nama ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $laporanData->withQueryString()->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada laporan</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.legend-color {
    width: 20px;
    height: 20px;
    border-radius: 3px;
    margin-right: 8px;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('populationChart').getContext('2d');
const chartData = @json($chartData);

let datasets = [];
const colors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];

if (chartData.type === 'semua') {
    let colorIndex = 0;
    Object.keys(chartData.datasets).forEach(jenis => {
        datasets.push({
            label: jenis.replace('_', ' ').toUpperCase(),
            data: chartData.datasets[jenis],
            borderColor: colors[colorIndex],
            backgroundColor: colors[colorIndex] + '20',
            fill: false,
            tension: 0.4
        });
        colorIndex++;
    });
} else {
    datasets.push({
        label: chartData.type === 'produksi_telur' ? 'Produksi Telur' : chartData.type.replace('_', ' ').toUpperCase(),
        data: Object.values(chartData.datasets)[0],
        borderColor: '#36A2EB',
        backgroundColor: '#36A2EB20',
        fill: false,
        tension: 0.4
    });
}

const maxY = chartData.type === 'produksi_telur' ? 1000 : 200;

new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.labels,
        datasets: datasets
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: chartData.type !== 'semua'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: maxY,
                title: {
                    display: true,
                    text: chartData.type === 'produksi_telur' ? 'Jumlah (Butir)' : 'Jumlah (Ekor)'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Bulan'
                }
            }
        }
    }
});
</script>
@endsection