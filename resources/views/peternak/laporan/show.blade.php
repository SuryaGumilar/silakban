@extends('layouts.app')

@section('title', 'Detail Laporan')

@push('styles')
<style>
    .detail-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 2rem;
    }
    
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-lahir { background-color: #d4edda; color: #155724; }
    .status-mati { background-color: #f8d7da; color: #721c24; }
    .status-hilang { background-color: #fff3cd; color: #856404; }
    .status-dijual { background-color: #d1ecf1; color: #0c5460; }
    
    .info-item {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 10px;
        border-left: 4px solid #667eea;
        margin-bottom: 1rem;
    }
    
    .info-item h6 {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 10px 25px;
        font-weight: 600;
    }
    
    .btn-warning, .btn-danger {
        border-radius: 25px;
        padding: 10px 25px;
        font-weight: 600;
    }
    
    .alert {
        border-radius: 10px;
        border: none;
    }
    
    .image-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .image-container img {
        width: 100%;
        height: auto;
        transition: transform 0.3s ease;
    }
    
    .image-container img:hover {
        transform: scale(1.05);
    }
    
    @media (max-width: 768px) {
        .detail-card {
            padding: 1.5rem;
        }
        
        .btn-group {
            width: 100%;
        }
        
        .btn-group .btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Laporan</h1>
        <a href="{{ route('peternak.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Alert jika tidak bisa edit/hapus -->
    @if($laporan->tgl_laporan !== now()->toDateString())
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Edit dan hapus laporan hanya tersedia di hari laporan dibuat saja.
        Laporan ini dibuat pada tanggal {{ date('d/m/Y', strtotime($laporan->tgl_laporan)) }}.
    </div>
    @endif

    <!-- Detail Card -->
    <div class="detail-card">
        <div class="row g-4">
            <!-- Kolom Informasi -->
            <div class="col-lg-8">
                <!-- Header Laporan -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1">Laporan {{ ucfirst($laporan->jenis_laporan) }}</h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            Dibuat pada {{ date('d/m/Y', strtotime($laporan->tgl_laporan)) }}
                        </p>
                    </div>
                    <span class="status-badge status-{{ $displayJenisLaporan === 'produksi_telur' ? 'lahir' : $displayJenisLaporan }}">
                        {{ $displayJenisLaporan === 'produksi_telur' ? 'Produksi Telur' : ucfirst($displayJenisLaporan) }}
                    </span>
                </div>

                <!-- Informasi Detail -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="info-item">
                            <h6><i class="fas fa-calendar-day me-2"></i>Tanggal Kejadian</h6>
                            <p class="mb-0">{{ date('d/m/Y', strtotime($laporan->tgl_kejadian)) }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="info-item">
                            <h6><i class="fas fa-user me-2"></i>Pelapor</h6>
                            <p class="mb-0">{{ $laporan->peternak->pengguna->nama }}</p>
                        </div>
                    </div>

                    @if($isUnggas)
                        @if($displayJenisLaporan === 'produksi_telur')
                            <div class="col-md-12">
                                <div class="info-item">
                                    <h6><i class="fas fa-egg me-2"></i>Jumlah Telur</h6>
                                    <p class="mb-0 h5 text-warning">{{ $laporan->jantan }} butir</p>
                                </div>
                            </div>
                        @else
                            <div class="col-md-12">
                                <div class="info-item">
                                    <h6><i class="fas fa-calculator me-2"></i>Jumlah (Ekor)</h6>
                                    <p class="mb-0 h5 text-danger">{{ $laporan->betina }} ekor</p>
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Tampilan untuk ternak biasa (yang sudah ada) -->
                        <div class="col-md-4">
                            <div class="info-item">
                                <h6><i class="fas fa-mars me-2"></i>Jantan</h6>
                                <p class="mb-0 h5 text-primary">{{ $laporan->jantan }} ekor</p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="info-item">
                                <h6><i class="fas fa-venus me-2"></i>Betina</h6>
                                <p class="mb-0 h5 text-danger">{{ $laporan->betina }} ekor</p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="info-item">
                                <h6><i class="fas fa-calculator me-2"></i>Total</h6>
                                <p class="mb-0 h5 text-success">{{ $laporan->jantan + $laporan->betina }} ekor</p>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <div class="info-item">
                            <h6><i class="fas fa-layer-group me-2"></i>Kelompok</h6>
                            <p class="mb-0">{{ $laporan->detailBantuan->kelompok->nama_kelompok }}</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <h6><i class="fas fa-cow me-2"></i>Jenis Ternak</h6>
                            <p class="mb-0">{{ $laporan->detailBantuan->jenis_ternak }}</p>
                        </div>
                    </div>
                </div>

                <!-- Keterangan -->
                @if($laporan->keterangan)
                <div class="info-item">
                    <h6><i class="fas fa-comment me-2"></i>Keterangan</h6>
                    <p class="mb-0">{{ $laporan->keterangan }}</p>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="mt-4">
                    @if($laporan->tgl_laporan === now()->toDateString())
                    <div class="btn-group" role="group">
                        <a href="{{ route('peternak.laporan.edit', $laporan) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <button type="button" class="btn btn-danger" onclick="showDeleteModal()">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </div>
                    @else
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Laporan ini tidak dapat diedit atau dihapus karena sudah melewati hari pembuatan.
                    </div>
                    @endif
                </div>
            </div>

            <!-- Kolom Foto -->
            <div class="col-lg-4">
                @if($laporan->foto_laporan)
                <div class="image-container mb-3">
                    <img src="{{ Storage::url($laporan->foto_laporan) }}" 
                         alt="Foto Laporan" 
                         class="img-fluid">
                </div>
                <p class="text-muted text-center">
                    <i class="fas fa-camera me-2"></i>Foto Laporan
                </p>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-image text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">Tidak ada foto laporan</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
@if($laporan->tgl_laporan === now()->toDateString())
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus Laporan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus laporan ini?</p>
                <div class="alert alert-danger">
                    <small><i class="fas fa-exclamation-triangle me-1"></i>
                        Data yang sudah dihapus tidak dapat dikembalikan!
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <form action="{{ route('peternak.laporan.destroy', $laporan) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function showDeleteModal() {
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush