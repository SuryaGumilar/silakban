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
    <div class="dashboard-card">
        <div class="filter-section">
            <h4 class="mb-3">
                <i class="fas fa-chart-line me-2"></i>
                Perkembangan Populasi Ternak
            </h4>
            
            <form id="chartFilterForm" class="row g-3">
                <div class="col-md-4">
                    <label for="jenis_ternak" class="form-label">Jenis Ternak</label>
                    <select class="form-select" id="jenis_ternak" name="jenis_ternak">
                        <option value="semua">Semua Jenis Ternak</option>
                        <option value="sapi">Sapi</option>
                        <option value="sapi_perah">Sapi Perah</option>
                        <option value="kerbau">Kerbau</option>
                        <option value="domba">Domba</option>
                        <option value="kambing">Kambing</option>
                        <option value="unggas_petelur">Unggas Petelur</option>
                        <option value="produksi_telur">Produksi Telur</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label for="tahun_laporan" class="form-label">Tahun Laporan</label>
                    <select class="form-select" id="tahun_laporan" name="tahun_laporan">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Tampilkan
                    </button>
                </div>
            </form>
        </div>
        
        <div class="chart-container">
            <canvas id="populationChart"></canvas>
            <div class="chart-note" id="chartNote">
                Data perubahan populasi mulai dicatat sejak Agustus 2025
            </div>
        </div>
    </div>

    <!-- Summary Table Section -->
    <div class="dashboard-card">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h5 class="mb-0">
                <i class="fas fa-table me-2 text-primary"></i>
                Ringkasan Per Kelompok
            </h5>
            <span class="badge bg-primary">{{ $summaryData->total() }} Total Data</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Kelompok</th>
                        <th>Tahun Anggaran</th>
                        <th>Jenis Ternak</th>
                        <th class="text-center">Populasi Awal</th>
                        <th class="text-center" colspan="4">Perkembangan</th>
                        <th class="text-center">Populasi Saat Ini</th>
                    </tr>
                    <tr>
                        <th colspan="3"></th>
                        <th class="text-center">Total (J/B)</th>
                        <th class="text-center bg-success text-white">Lahir</th>
                        <th class="text-center bg-danger text-white">Mati</th>
                        <th class="text-center bg-warning text-dark">Hilang</th>
                        <th class="text-center bg-info text-white">Dijual</th>
                        <th class="text-center">Total (J/B)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summaryData as $data)
                    <tr onclick="window.location='{{ route('admin.laporan.index', $data->id_kelompok) }}'" style="cursor: pointer;">
                        <td>
                            <strong>{{ $data->nama_kelompok }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $data->tahun_anggaran }}</span>
                        </td>
                        <td>
                            <span class="badge bg-primary">
                                {{ ucfirst(str_replace('_', ' ', $data->jenis_ternak)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <strong>{{ number_format($data->total_populasi_awal) }}</strong>
                            @if($data->jenis_ternak !== 'unggas_petelur')
                                <br>
                                <small class="text-muted">
                                    ({{ $data->populasi_awal_jantan }}/{{ $data->populasi_awal_betina }})
                                </small>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success">{{ number_format($data->total_lahir) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger">{{ number_format($data->total_mati) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">{{ number_format($data->total_hilang) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info">{{ number_format($data->total_dijual) }}</span>
                        </td>
                        <td class="text-center">
                            @if($data->jenis_ternak === 'unggas_petelur')
                                <strong>{{ number_format($data->produksi_telur) }}</strong>
                                <br>
                                <small class="text-muted">(produksi telur)</small>
                            @else
                                <strong>{{ number_format($data->total_populasi_akhir) }}</strong>
                                <br>
                                <small class="text-muted">
                                    ({{ $data->populasi_akhir_jantan }}/{{ $data->populasi_akhir_betina }})
                                </small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data bantuan ternak</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($summaryData->hasPages())
        <div class="d-flex justify-content-center p-3">
            {{ $summaryData->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    let populationChart;
    
    // Initialize chart on page load
    document.addEventListener('DOMContentLoaded', function() {
        initializeChart(@json($chartData));
        
        // Handle form submission
        document.getElementById('chartFilterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            updateChart();
        });
    });
    
    function initializeChart(data) {
        const ctx = document.getElementById('populationChart').getContext('2d');
        
        if (populationChart) {
            populationChart.destroy();
        }
        
        populationChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: data.datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Perkembangan Populasi Ternak',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    },
                    legend: {
                        display: data.datasets.length > 1,
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: data.maxY,
                        ticks: {
                            stepSize: data.maxY === 1000 ? 100 : 20
                        },
                        title: {
                            display: true,
                            text: data.maxY === 1000 ? 'Jumlah (butir)' : 'Jumlah (ekor)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Bulan'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                elements: {
                    point: {
                        radius: 4,
                        hoverRadius: 8
                    }
                }
            }
        });
        
        // Update chart note
        document.getElementById('chartNote').textContent = data.note;
    }
    
    function updateChart() {
        const formData = new FormData(document.getElementById('chartFilterForm'));
        const params = new URLSearchParams(formData);
        
        fetch(`{{ route('admin.dashboard.chart-data') }}?${params}`)
            .then(response => response.json())
            .then(data => {
                initializeChart(data);
            })
            .catch(error => {
                console.error('Error updating chart:', error);
                alert('Terjadi kesalahan saat memperbarui grafik');
            });
    }
</script>
@endsection