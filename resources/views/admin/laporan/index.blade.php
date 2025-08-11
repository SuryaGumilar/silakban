@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4>Laporan Perkembangan Ternak</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Informasi Kelompok -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Informasi Kelompok</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Kolom Kiri -->
                        <div class="col-12 col-md-6">
                            <div class="info-item mb-3">
                                <strong class="text-muted">Nama Kelompok:</strong>
                                <p class="mb-1">{{ $kelompokData->nama_kelompok }}</p>
                            </div>
                            <div class="info-item mb-3">
                                <strong class="text-muted">Tahun Anggaran:</strong>
                                <p class="mb-1">{{ $kelompokData->tahun_anggaran }}</p>
                            </div>
                            <div class="info-item mb-3">
                                <strong class="text-muted">Jenis Ternak:</strong>
                                <p class="mb-1">
                                    <span class="badge bg-primary text-uppercase">
                                        {{ str_replace('_', ' ', $kelompokData->jenis_ternak) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-12 col-md-6">
                            <div class="info-item mb-3">
                                <strong class="text-muted">Alamat:</strong>
                                <p class="mb-1">{{ $kelompokData->alamat }}</p>
                            </div>
                            <div class="info-item mb-3">
                                <strong class="text-muted">Desa:</strong>
                                <p class="mb-1">{{ $kelompokData->desa }}</p>
                            </div>
                            <div class="info-item mb-3">
                                <strong class="text-muted">Kecamatan:</strong>
                                <p class="mb-1">{{ $kelompokData->kecamatan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Populasi Awal -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-12">
                            <h6 class="mb-3">Populasi Awal</h6>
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
                                            <h4 class="mb-1" style="color: #d63384;">{{ number_format($kelompokData->populasi_awal_betina) }}</h4>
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
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Data Laporan Perkembangan</h5>
                </div>
                <div class="card-body p-0">
                    @if($laporan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" style="font-size: 1.1rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Tanggal Laporan</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Tanggal Kejadian</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Laporan Perkembangan</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Populasi Saat Ini</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Pelapor</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Keterangan</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Foto</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Catatan Petugas</th>
                                        <th class="text-center" style="font-size: 1.2rem; font-weight: 600;">Validator</th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th colspan="2"></th>
                                        <th class="text-center">
                                            @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                <small style="font-size: 0.95rem;">Prod.Telur | Mati | Hilang | Dijual</small>
                                            @else
                                                <small style="font-size: 0.95rem;">Lahir | Mati | Hilang | Dijual</small>
                                            @endif
                                        </th>
                                        <th class="text-center">
                                            @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                <small style="font-size: 0.95rem;">Total Pop | Total Prod.Telur</small>
                                            @else
                                                <small style="font-size: 0.95rem;">Jantan | Betina | Total</small>
                                            @endif
                                        </th>
                                        <th colspan="5"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($laporanData as $item)
                                        <tr>
                                            <td class="text-center" style="font-size: 1.1rem;">
                                                {{ \Carbon\Carbon::parse($item->tgl_laporan)->format('d/m/Y') }}
                                            </td>
                                            <td class="text-center" style="font-size: 1.1rem;">
                                                {{ \Carbon\Carbon::parse($item->tgl_kejadian)->format('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <span class="badge bg-success" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                        {{ $item->laporan_perkembangan['lahir'] }}
                                                    </span>
                                                    <span class="badge bg-danger" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                        {{ $item->laporan_perkembangan['mati'] }}
                                                    </span>
                                                    <span class="badge bg-warning text-dark" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                        {{ $item->laporan_perkembangan['hilang'] }}
                                                    </span>
                                                    <span class="badge bg-info text-dark" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                        {{ $item->laporan_perkembangan['dijual'] }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($kelompokData->jenis_ternak === 'unggas_petelur')
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                            {{ $item->populasi_saat_ini['total_pop'] }}
                                                        </span>
                                                        <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                            {{ $item->populasi_saat_ini['total_prod_telur'] }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                            {{ $item->populasi_saat_ini['jantan'] }}
                                                        </span>
                                                        <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                            {{ $item->populasi_saat_ini['betina'] }}
                                                        </span>
                                                        <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                            {{ $item->populasi_saat_ini['total'] }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                                    {{ $item->pelapor }}
                                                </span>
                                            </td>
                                            <td class="text-center" style="font-size: 1.1rem;">
                                                {{ $item->keterangan ?: '-' }}
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    @if($item->foto_laporan)
                                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#fotoModal{{ $item->id_laporan }}_laporan">
                                                            <i class="bi bi-image-fill"></i>
                                                        </button>
                                                    @endif
                                                    @if($item->foto_monitoring)
                                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#fotoModal{{ $item->id_laporan }}_monitoring">
                                                            <i class="bi bi-camera-fill"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center" style="font-size: 1.1rem;">
                                                {{ $item->catatan_petugas ?: '-' }}
                                            </td>
                                            <td class="text-center" style="font-size: 1.1rem;">
                                                {{ $item->validator ?: '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4" style="font-size: 1.1rem;">
                                                <i class="bi bi-inbox me-2"></i>Tidak ada data laporan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        {{-- Pagination --}}
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                <p class="text-muted mb-0" style="font-size: 1rem;">
                                    Menampilkan {{ $laporan->firstItem() ?? 0 }} - {{ $laporan->lastItem() ?? 0 }} 
                                    dari {{ $laporan->total() }} data
                                </p>
                            </div>
                            <div>
                                {{ $laporan->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-inbox-fill fs-1 mb-3"></i>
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