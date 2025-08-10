@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .dashboard-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
    }
    
    .chart-container {
        position: relative;
        height: 400px;
        padding: 1rem;
    }
    
    .filter-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 12px 12px 0 0;
    }
    
    .table-responsive {
        border-radius: 0 0 12px 12px;
        overflow: hidden;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1.5rem;
        transition: transform 0.2s;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .form-select, .form-control {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: border-color 0.2s;
    }
    
    .form-select:focus, .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .table th {
        background-color: #f8fafc;
        color: #4a5568;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
    }
    
    .text-muted {
        color: #64748b !important;
    }
    
    .chart-note {
        font-size: 0.875rem;
        color: #64748b;
        text-align: center;
        margin-top: 1rem;
        font-style: italic;
    }
    
    @media (max-width: 768px) {
        .chart-container {
            height: 300px;
            padding: 0.5rem;
        }
        
        .filter-section {
            padding: 1rem;
        }
        
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .btn-primary {
            width: 100%;
            margin-top: 1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-3 px-md-4">
    <!-- Chart Section -->
    <div class="row mb-4 mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0 text-center">Chart Perkembangan Ternak</h5>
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
                        {{-- <input type="hidden" name="kelompok" value="{{ $selectedKelompok }}">
                        <input type="hidden" name="periode" value="{{ $selectedPeriode }}"> --}}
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

    <!-- Summary Table Section -->
    <div class="dashboard-card">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h5 class="mb-0">
                <i class="bi bi-table me-2 text-primary"></i>
                Ringkasan Per Kelompok
            </h5>
            <span class="badge bg-primary">{{ $summaryData->total() }} Total Data</span>
        </div>
        
        <!-- Filter Section (NEW) -->
        <div class="p-3 border-bottom">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2">
                <div class="col-md-4">
                    <label class="form-label">Tahun Anggaran</label>
                    <select name="tahun_anggaran" class="form-select" onchange="this.form.submit()">
                        <option value="semua" {{ $selectedTahunAnggaran == 'semua' ? 'selected' : '' }}>Semua</option>
                        @foreach($tahunAnggaranList as $tahun)
                            <option value="{{ $tahun }}" {{ $selectedTahunAnggaran == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <!-- Keep existing filters for chart if any -->
                <input type="hidden" name="jenis_ternak" value="{{ $selectedJenisTernak }}">
                <input type="hidden" name="tahun" value="{{ $selectedTahun }}">
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Kelompok</th>
                        <th>Tahun Anggaran</th>
                        <th class="align-middle">Jenis Ternak</th>
                        <th class="text-center">Populasi Awal</th>
                        <th class="text-center align-middle" colspan="4">Perkembangan Populasi</th>
                        <th class="text-center">Populasi Saat Ini</th>
                        <th class="text-center">Produksi Telur</th>
                    </tr>
                    <tr>
                        <th colspan="3"></th>
                        <th class="text-center" style="white-space: nowrap;">Total (J/B)</th>
                        <th class="text-center align-middle bg-success text-white">Lahir</th>
                        <th class="text-center align-middle bg-danger text-white">Mati</th>
                        <th class="text-center align-middle bg-warning text-dark">Hilang</th>
                        <th class="text-center align-middle bg-info text-dark">Dijual</th>
                        <th class="text-center" style="white-space: nowrap;">Total (J/B)</th>
                        <th class="text-center" style="white-space: nowrap;">Total (Butir)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summaryData as $data)
                    <tr onclick="window.location='{{ route('admin.laporan.index', $data->id_detail_bantuan) }}'" style="cursor: pointer;">
                        <td>
                            <strong>{{ $data->nama_kelompok }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $data->tahun_anggaran }}</span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ ucwords(str_replace('_', ' ', $data->jenis_ternak)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($data->jenis_ternak !== 'unggas_petelur')
                                <strong>{{ number_format($data->total_populasi_awal) }}</strong>
                                <br>
                                <small class="text-muted">
                                    ({{ $data->populasi_awal_jantan }}/{{ $data->populasi_awal_betina }})
                                </small>
                            @elseif($data->jenis_ternak == 'unggas_petelur')
                                <strong>{{ number_format($data->populasi_awal_betina) }}</strong>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($data->jenis_ternak !== 'unggas_petelur')
                                <span class="badge bg-success">{{ number_format($data->total_lahir) }}</span>
                            @elseif($data->jenis_ternak == 'unggas_petelur')
                                <span class="badge bg-success">0</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger">{{ number_format($data->total_mati) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">{{ number_format($data->total_hilang) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">{{ number_format($data->total_dijual) }}</span>
                        </td>
                        <td class="text-center">
                            @if($data->jenis_ternak === 'unggas_petelur')
                                @if($data->has_reports > 0)
                                    <strong>{{ number_format($data->populasi_akhir_betina) }}</strong>
                                @else
                                    <strong>{{ number_format($data->populasi_awal_betina) }}</strong>
                                    <small class="text-muted d-block">(Data Awal)</small>
                                @endif
                            @else
                                @if($data->has_reports > 0)
                                    <strong>{{ number_format($data->total_populasi_akhir) }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        ({{ $data->populasi_akhir_jantan }}/{{ $data->populasi_akhir_betina }})
                                    </small>
                                @else
                                    <strong>{{ number_format($data->total_populasi_awal) }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        ({{ $data->populasi_awal_jantan }}/{{ $data->populasi_awal_betina }})
                                    </small>
                                    <small class="text-muted d-block">(Data Awal)</small>
                                @endif
                            @endif
                        </td>
                        <td class="text-center">
                            @if($data->jenis_ternak !== 'unggas_petelur')
                                <span>-</span>
                            @elseif($data->jenis_ternak == 'unggas_petelur')
                                <span class="badge bg-success">{{ number_format($data->total_lahir) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <i class="bi bi-inbox-fill fs-1 text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data bantuan ternak</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($summaryData->hasPages())
        <div class="d-flex justify-content-center p-3">
            {{ $summaryData->appends(request()->query())->links() }}
        </div>
        @endif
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
    
    const maxY = (chartData.type === 'produksi_telur' || chartData.type === 'unggas_petelur') ? 1000 : 200;
    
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
</script>
@endsection