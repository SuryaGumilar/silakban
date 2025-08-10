@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container-fluid py-4">
    <!-- Chart Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h5 class="mb-0">Chart Perkembangan Ternak</h5>
                </div>
                <div class="card-body">
                    <!-- Filter Controls -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Ternak</label>
                            <select name="jenis_ternak" class="form-select">
                                @foreach($jenisTernak as $key => $value)
                                    <option value="{{ $key }}" {{ $selectedJenisTernak == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tahun Laporan</label>
                            <select name="tahun" class="form-select">
                                @foreach($tahunList as $tahun)
                                    <option value="{{ $tahun }}" {{ $selectedTahun == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex d-md-block align-items-center">
                            <div class="w-100">
                                <label class="form-label d-none d-md-block">&nbsp;</label>
                                <button type="submit" class="btn btn-primary">Tampilkan</button>
                            </div>
                        </div>
                        <!-- Hidden inputs untuk filter tabel -->
                        <input type="hidden" name="kelompok" value="{{ $selectedKelompok }}">
                        <input type="hidden" name="periode" value="{{ $selectedPeriode }}">
                    </form>

                    <!-- Chart Container -->
                    <div class="chart-container" style="height: 300px;">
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
                <div class="card-header text-center">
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
                            <label class="form-label">Waktu Laporan</label>
                            <select name="periode" class="form-select">
                                <option value="terbaru" {{ $selectedPeriode == 'terbaru' ? 'selected' : '' }}>Semua</option>
                                <option value="7_hari" {{ $selectedPeriode == '7_hari' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                <option value="1_bulan" {{ $selectedPeriode == '1_bulan' ? 'selected' : '' }}>1 Bulan Terakhir</option>
                                <option value="2_bulan" {{ $selectedPeriode == '2_bulan' ? 'selected' : '' }}>2 Bulan Terakhir</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex d-md-block align-items-center">
                            <div class="w-100">
                                <label class="form-label d-none d-md-block">&nbsp;</label>
                                <button type="submit" class="btn btn-primary">Tampilkan</button>
                            </div>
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
                                    <th class="text-center align-middle">Nama Kelompok</th>
                                    <th class="text-center align-middle">Tanggal Laporan</th>
                                    <th class="text-center align-middle">Tanggal Kejadian</th>
                                    <th class="text-center align-middle">Jenis Ternak</th>
                                    <th class="text-center align-middle" colspan="4">Perkembangan Populasi</th>
                                    <th class="text-center align-middle">Populasi Saat Ini</th>
                                    <th class="text-center align-middle">Produksi Telur</th>
                                    <th class="text-center align-middle">Divalidasi oleh</th>
                                </tr>
                                <tr>
                                    <th colspan="4"></th>
                                    <th class="text-center align-middle bg-success text-white">Lahir</th>
                                    <th class="text-center align-middle bg-danger text-white">Mati</th>
                                    <th class="text-center align-middle bg-warning text-dark">Hilang</th>
                                    <th class="text-center align-middle bg-info text-dark">Dijual</th>
                                    <th class="border-0 text-center align-middle">
                                        <small style="white-space: nowrap;">Total (J/B)</small>
                                    </th>
                                    <th class="border-0"></th>
                                    <th class="border-0"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanData as $laporan)
                                <tr style="cursor: pointer;" onclick="window.location.href='{{ route('petugas.validasi-laporan.show', $laporan->id_laporan) }}'">
                                    <td>{{ $laporan->nama_kelompok }}</td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tgl_laporan)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tgl_kejadian)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucwords(str_replace('_', ' ', $laporan->jenis_ternak)) }}
                                        </span>
                                    </td>
                                    @php
                                        $lahir = ($laporan->jenis_laporan == 'lahir' && $laporan->jenis_ternak != 'unggas_petelur') ? ($laporan->jantan + $laporan->betina) : 0;
                                        $mati = $laporan->jenis_laporan == 'mati' ? ($laporan->jantan + $laporan->betina) : 0;
                                        $hilang = $laporan->jenis_laporan == 'hilang' ? ($laporan->jantan + $laporan->betina) : 0;
                                        $dijual = $laporan->jenis_laporan == 'dijual' ? ($laporan->jantan + $laporan->betina) : 0;
                                    @endphp
                                    <td class="col-3 text-center">
                                        <span class="badge bg-success text-white small">{{ $lahir }}</span>
                                    </td>
                                    <td class="col-3 text-center">
                                        <span class="badge bg-danger text-white small">{{ $mati }}</span>
                                    </td>
                                    <td class="col-3 text-center">
                                        <span class="badge bg-warning text-dark small">{{ $hilang }}</span>
                                    </td>
                                    <td class="col-3 text-center">
                                        <span class="badge bg-info text-dark small">{{ $dijual }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            if($laporan->jenis_ternak == 'unggas_petelur') {
                                                $totalPopulasi = $laporan->populasi_akhir_betina ?? 0;
                                                $displayText = '<strong>' . $totalPopulasi . '</strong>';
                                            } else {
                                                $totalPopulasi = $laporan->total_populasi_akhir ?? 0;
                                                $jantan = $laporan->populasi_akhir_jantan ?? 0;
                                                $betina = $laporan->populasi_akhir_betina ?? 0;
                                                $displayText = '<strong>' . $totalPopulasi . '</strong>' . '<br><small class="text-muted">(' . $jantan . '/' . $betina . ')</small>';
                                            }
                                        @endphp
                                        {!! $displayText !!}
                                    </td>
                                    <td class="text-center">
                                        @if($laporan->jenis_ternak == 'unggas_petelur')
                                            @php
                                                $produksiTelur = $laporan->populasi_akhir_jantan ?? 0;
                                            @endphp
                                            <span class="badge bg-success">{{ $produksiTelur }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($laporan->id_pengguna)
                                            {{ $laporan->pengguna->nama }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($laporanData->hasPages())
                        <div class="card-footer bg-light border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    Menampilkan {{ $laporanData->firstItem() }} - {{ $laporanData->lastItem() }} 
                                    dari {{ $laporanData->total() }} laporan
                                </div>
                                <div class="mt-3">
                                    {{ $laporanData->withQueryString()->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        </div>
                    @endif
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

<!-- Modal Success -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                </div>
                <h5 class="mb-3">Berhasil!</h5>
                <p class="mb-3" id="successMessage">
                    {{ session('success') ?? 'Berhasil diproses.' }}
                </p>
                <button type="button" class="btn btn-success" onclick="closeSuccessModal()">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Error -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-x-circle-fill fs-1 text-danger"></i>
                </div>
                <h5 class="mb-3">Error!</h5>
                <p class="mb-3" id="errorMessage">
                    {{ session('error') ?? 'Terjadi kesalahan saat memproses data.' }}
                </p>
                <button type="button" class="btn btn-danger" onclick="closeErrorModal()">OK</button>
            </div>
        </div>
    </div>
</div>
@if(session('success'))
    <script>
        new bootstrap.Modal(document.getElementById('successModal')).show();
    </script>
@endif

@if(session('error'))
    <script>
        new bootstrap.Modal(document.getElementById('errorModal')).show();
    </script>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('populationChart').getContext('2d');
    const chartData = @json($chartData);
    
    let datasets = [];
    const colors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];
    
    // Fungsi untuk membersihkan data (hapus null di awal dan akhir)
    function cleanData(data) {
        let cleanedData = [...data];
        let firstValidIndex = -1;
        let lastValidIndex = -1;
        
        // Cari index pertama dan terakhir yang bukan null
        for (let i = 0; i < cleanedData.length; i++) {
            if (cleanedData[i] !== null) {
                if (firstValidIndex === -1) firstValidIndex = i;
                lastValidIndex = i;
            }
        }
        
        // Hapus null di awal dan akhir
        for (let i = 0; i < cleanedData.length; i++) {
            if (i < firstValidIndex || i > lastValidIndex) {
                cleanedData[i] = null;
            }
        }
        
        return cleanedData;
    }
    
    if (chartData.type === 'semua') {
        let colorIndex = 0;
        Object.keys(chartData.datasets).forEach(jenis => {
            datasets.push({
                label: jenis.replace('_', ' ').toUpperCase(),
                data: cleanData(chartData.datasets[jenis]),
                borderColor: colors[colorIndex],
                backgroundColor: colors[colorIndex] + '20',
                fill: false,
                tension: 0.1,
                pointRadius: 3,
                pointHoverRadius: 5,
                spanGaps: false, // Jangan hubungkan titik yang terputus
                pointBackgroundColor: colors[colorIndex],
                pointBorderColor: colors[colorIndex]
            });
            colorIndex++;
        });
    } else {
        datasets.push({
            label: chartData.type === 'produksi_telur' ? 'Produksi Telur' : chartData.type.replace('_', ' ').toUpperCase(),
            data: cleanData(Object.values(chartData.datasets)[0]),
            borderColor: '#36A2EB',
            backgroundColor: '#36A2EB20',
            fill: false,
            tension: 0.1,
            pointRadius: 3,
            pointHoverRadius: 5,
            spanGaps: false,
            pointBackgroundColor: '#36A2EB',
            pointBorderColor: '#36A2EB'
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
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        title: function(context) {
                            return context[0].label;
                        },
                        label: function(context) {
                            if (context.parsed.y === null) {
                                return context.dataset.label + ': Tidak ada data';
                            }
                            const unit = chartData.type === 'produksi_telur' ? ' butir' : ' ekor';
                            return context.dataset.label + ': ' + context.parsed.y.toLocaleString() + unit;
                        }
                    },
                    filter: function(tooltipItem) {
                        return tooltipItem.parsed.y !== null;
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: maxY,
                    title: {
                        display: true,
                        text: chartData.type === 'produksi_telur' ? 'Jumlah (Butir)' : 'Jumlah (Ekor)'
                    },
                    grid: {
                        color: '#e0e0e0'
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Periode (Bulan - Minggu)'
                    },
                    ticks: {
                        maxRotation: 45,
                        minRotation: 0
                    },
                    grid: {
                        color: '#f0f0f0'
                    }
                }
            },
            elements: {
                line: {
                    borderWidth: 2
                },
                point: {
                    radius: function(context) {
                        return context.parsed.y === null ? 0 : 3;
                    }
                }
            }
        }
    });

    function openSuccessModal(message) {
        document.getElementById('successMessage').textContent = message;
        new bootstrap.Modal(document.getElementById('successModal')).show();
    }

    function openErrorModal(message) {
        document.getElementById('errorMessage').textContent = message;
        new bootstrap.Modal(document.getElementById('errorModal')).show();
    }

    function closeSuccessModal() {
        bootstrap.Modal.getInstance(document.getElementById('successModal')).hide();
    }

    function closeErrorModal() {
        bootstrap.Modal.getInstance(document.getElementById('errorModal')).hide();
    }
</script>
@endsection