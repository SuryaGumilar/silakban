@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="text-primary fw-bold">Laporan Perkembangan Ternak</h2>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Informasi Kelompok -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Informasi Kelompok</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <strong class="text-muted">Nama Kelompok:</strong>
                                <p class="mb-1">{{ $kelompokData->nama_kelompok }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <strong class="text-muted">Tahun Anggaran:</strong>
                                <p class="mb-1">{{ $kelompokData->tahun_anggaran }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-item">
                                <strong class="text-muted">Desa:</strong>
                                <p class="mb-1">{{ $kelompokData->desa }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-item">
                                <strong class="text-muted">Kecamatan:</strong>
                                <p class="mb-1">{{ $kelompokData->kecamatan }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-item">
                                <strong class="text-muted">Jenis Ternak:</strong>
                                <p class="mb-1">
                                    <span class="badge bg-info text-uppercase">
                                        {{ str_replace('_', ' ', $kelompokData->jenis_ternak) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-item">
                                <strong class="text-muted">Alamat:</strong>
                                <p class="mb-1">{{ $kelompokData->alamat }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Populasi Awal -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">Populasi Awal</h6>
                            @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="bg-light p-3 rounded text-center">
                                            <h4 class="text-success mb-1">{{ number_format($kelompokData->populasi_awal_betina) }}</h4>
                                            <small class="text-muted">Total Populasi Awal</small>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="bg-light p-3 rounded text-center">
                                            <h4 class="text-primary mb-1">{{ number_format($kelompokData->populasi_awal_jantan) }}</h4>
                                            <small class="text-muted">Jantan</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="bg-light p-3 rounded text-center">
                                            <h4 class="text-info mb-1">{{ number_format($kelompokData->populasi_awal_betina) }}</h4>
                                            <small class="text-muted">Betina</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="bg-light p-3 rounded text-center">
                                            <h4 class="text-success mb-1">{{ number_format($kelompokData->total_populasi_awal) }}</h4>
                                            <small class="text-muted">Total</small>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Data Laporan Perkembangan</h5>
                </div>
                <div class="card-body p-0">
                    @if($laporan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Tanggal Laporan</th>
                                        <th class="text-center">Tanggal Kejadian</th>
                                        <th class="text-center">Laporan Perkembangan</th>
                                        <th class="text-center">Populasi Saat Ini</th>
                                        <th class="text-center">Pelapor</th>
                                        <th class="text-center">Keterangan</th>
                                        <th class="text-center">Foto</th>
                                        <th class="text-center">Catatan Petugas</th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th colspan="2"></th>
                                        <th class="text-center">
                                            @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                <small>Prod.Telur | Mati | Hilang | Dijual</small>
                                            @else
                                                <small>Lahir | Mati | Hilang | Dijual</small>
                                            @endif
                                        </th>
                                        <th class="text-center">
                                            @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                <small>Total Pop | Total Prod.Telur</small>
                                            @else
                                                <small>Jantan | Betina | Total</small>
                                            @endif
                                        </th>
                                        <th colspan="4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $populasiRunning = $kelompokData->jenis_ternak === 'unggas_petelur' 
                                            ? ['total' => $kelompokData->populasi_awal_betina, 'produksi_total' => 0]
                                            : ['jantan' => $kelompokData->populasi_awal_jantan, 'betina' => $kelompokData->populasi_awal_betina];
                                    @endphp
                                    
                                    @foreach($laporan->reverse() as $item)
                                        @php
                                            // Update populasi running
                                            if($kelompokData->jenis_ternak === 'unggas_petelur') {
                                                switch($item->jenis_laporan) {
                                                    case 'lahir':
                                                        $populasiRunning['produksi_total'] += ($item->jantan + $item->betina);
                                                        break;
                                                    case 'mati':
                                                    case 'hilang':
                                                    case 'dijual':
                                                        $populasiRunning['total'] -= ($item->jantan + $item->betina);
                                                        break;
                                                }
                                            } else {
                                                switch($item->jenis_laporan) {
                                                    case 'lahir':
                                                        $populasiRunning['jantan'] += $item->jantan;
                                                        $populasiRunning['betina'] += $item->betina;
                                                        break;
                                                    case 'mati':
                                                    case 'hilang':
                                                    case 'dijual':
                                                        $populasiRunning['jantan'] -= $item->jantan;
                                                        $populasiRunning['betina'] -= $item->betina;
                                                        break;
                                                }
                                            }
                                        @endphp
                                        
                                        <tr>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_laporan)->format('d/m/Y') }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_kejadian)->format('d/m/Y') }}</td>
                                            <td class="text-center">
                                                @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <span class="badge bg-warning">{{ $item->jenis_laporan === 'lahir' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                        <span class="badge bg-danger">{{ $item->jenis_laporan === 'mati' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                        <span class="badge bg-secondary">{{ $item->jenis_laporan === 'hilang' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                        <span class="badge bg-success">{{ $item->jenis_laporan === 'dijual' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                    </div>
                                                @else
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <span class="badge bg-primary">{{ $item->jenis_laporan === 'lahir' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                        <span class="badge bg-danger">{{ $item->jenis_laporan === 'mati' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                        <span class="badge bg-secondary">{{ $item->jenis_laporan === 'hilang' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                        <span class="badge bg-success">{{ $item->jenis_laporan === 'dijual' ? ($item->jantan + $item->betina) : 0 }}</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <span class="badge bg-info">{{ max(0, $populasiRunning['total']) }}</span>
                                                        <span class="badge bg-warning">{{ $populasiRunning['produksi_total'] }}</span>
                                                    </div>
                                                @else
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <span class="badge bg-primary">{{ max(0, $populasiRunning['jantan']) }}</span>
                                                        <span class="badge bg-info">{{ max(0, $populasiRunning['betina']) }}</span>
                                                        <span class="badge bg-success">{{ max(0, $populasiRunning['jantan'] + $populasiRunning['betina']) }}</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark">{{ $item->pelapor }}</span>
                                            </td>
                                            <td class="text-center">
                                                <small>{{ $item->keterangan ?: '-' }}</small>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    @if($item->foto_laporan)
                                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#fotoModal{{ $item->id_laporan }}_laporan">
                                                            <i class="fas fa-image"></i>
                                                        </button>
                                                    @endif
                                                    @if($item->foto_monitoring)
                                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#fotoModal{{ $item->id_laporan }}_monitoring">
                                                            <i class="fas fa-camera"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <small>{{ $item->catatan_petugas ?: '-' }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <h5>Belum ada laporan</h5>
                                <p>Belum ada laporan perkembangan untuk kelompok ini.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk foto -->
@foreach($laporan as $item)
    @if($item->foto_laporan)
        <div class="modal fade" id="fotoModal{{ $item->id_laporan }}_laporan" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Foto Laporan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('storage/' . $item->foto_laporan) }}" class="img-fluid rounded" alt="Foto Laporan">
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    @if($item->foto_monitoring)
        <div class="modal fade" id="fotoModal{{ $item->id_laporan }}_monitoring" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Foto Monitoring</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('storage/' . $item->foto_monitoring) }}" class="img-fluid rounded" alt="Foto Monitoring">
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<style>
.info-item {
    margin-bottom: 0.5rem;
}

.info-item strong {
    font-size: 0.9rem;
    display: block;
    margin-bottom: 0.25rem;
}

.table th {
    font-size: 0.85rem;
    font-weight: 600;
    white-space: nowrap;
}

.table td {
    font-size: 0.85rem;
    vertical-align: middle;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .badge {
        font-size: 0.7rem;
    }
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
    }
}
</style>
@endsection