@extends('layouts.app')

@section('title', 'Detail Laporan')

@push('styles')
<style>
    .detail-card {
        background: white;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }
    
    .status-lahir { background-color: #d4edda; color: #155724; }
    .status-mati { background-color: #f8d7da; color: #721c24; }
    .status-hilang { background-color: #fff3cd; color: #856404; }
    .status-dijual { background-color: #d1ecf1; color: #0c5460; }
    
    .info-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .info-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .info-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .info-value {
        color: #212529;
        margin-bottom: 0;
        font-size: 1rem;
    }
    
    .count-box {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        border: 1px solid #e9ecef;
    }
    
    .count-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .count-value {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }
    
    .betina-color {
        color: #e91e63 !important;
    }
    
    .validation-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 2rem;
    }
    
    .validation-status {
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
    
    .validation-validated {
        background-color: #d4edda;
        border-left: 5px solid #28a745;
    }
    
    .validation-pending {
        background-color: #fff3cd;
        border-left: 5px solid #ffc107;
    }
    
    .btn-photo {
        border-radius: 8px;
        font-size: 0.875rem;
        padding: 10px 20px;
    }
    
    .photo-placeholder {
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 3rem 1rem;
        text-align: center;
        color: #6c757d;
    }
    
    .modal-photo img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }
    
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }
        
        .count-box {
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .btn-group {
            width: 100%;
            flex-direction: column;
        }
        
        .btn-group .btn {
            margin-bottom: 0.5rem;
        }
        
        .validation-card {
            padding: 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('peternak.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>    

    <!-- Alert jika tidak bisa edit/hapus -->
    <div class="alert alert-warning d-flex align-items-center mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>
            <strong>Perhatian!</strong> Edit dan hapus laporan tidak bisa dilakukan jika sudah lewat 30 menit sejak laporan dibuat/jika sudah divalidasi oleh petugas.
            <br>Laporan ini dibuat pada {{ $laporan->created_at->format('d/m/Y H:i') }}.
        </div>
    </div>

    <!-- Card Detail Laporan -->
    <div class="card detail-card">
        <div class="card-header">
            <h4 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>Detail Laporan
            </h4>
        </div>
        <div class="card-body">
            <!-- Pelapor -->
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-person me-2"></i>Pelapor
                </div>
                <div class="info-value">{{ $laporan->peternak->pengguna->nama }}</div>
            </div>

            <!-- Tanggal Laporan & Tanggal Kejadian -->
            <div class="info-section">
                <div class="row">
                    <div class="col-6">
                        <div class="info-label">
                            <i class="bi bi-calendar3 me-2"></i>Tanggal Laporan
                        </div>
                        <div class="info-value">{{ date('d/m/Y', strtotime($laporan->tgl_laporan)) }}</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">
                            <i class="bi bi-calendar-event me-2"></i>Tanggal Kejadian
                        </div>
                        <div class="info-value">{{ date('d/m/Y', strtotime($laporan->tgl_kejadian)) }}</div>
                    </div>
                </div>
            </div>

            <!-- Jenis Laporan -->
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-tag me-2"></i>Jenis Laporan
                </div>
                <div class="info-value">
                    @php
                        $displayJenisLaporan = $laporan->jenis_laporan;
                        $isUnggas = $laporan->detailBantuan->jenis_ternak === 'unggas_petelur';
                        
                        if ($isUnggas && $laporan->jenis_laporan === 'lahir' && $laporan->jantan > 0 && $laporan->betina == 0) {
                            $displayJenisLaporan = 'produksi_telur';
                        }
                    @endphp
                    <span class="status-badge status-{{ $displayJenisLaporan === 'produksi_telur' ? 'lahir' : $displayJenisLaporan }}">
                        {{ $displayJenisLaporan === 'produksi_telur' ? 'Produksi Telur' : ucfirst($displayJenisLaporan) }}
                    </span>
                </div>
            </div>

            <!-- Jumlah Ternak -->
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-calculator me-2"></i>Jumlah
                </div>
                @if($isUnggas)
                    @if($displayJenisLaporan === 'produksi_telur')
                        <div class="row">
                            <div class="col-12">
                                <div class="count-box">
                                    <div class="count-label">
                                        <i class="bi bi-egg me-1"></i>Telur
                                    </div>
                                    <p class="count-value text-warning">{{ $laporan->jantan }} butir</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-12">
                                <div class="count-box">
                                    <div class="count-label">Jumlah (Ekor)</div>
                                    <p class="count-value betina-color">{{ $laporan->betina }} ekor</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="count-box">
                                <div class="count-label">
                                    <i class="bi bi-gender-male me-1"></i>Jantan
                                </div>
                                <p class="count-value text-primary">{{ $laporan->jantan }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="count-box">
                                <div class="count-label">
                                    <i class="bi bi-gender-female me-1"></i>Betina
                                </div>
                                <p class="count-value betina-color">{{ $laporan->betina }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="count-box">
                                <div class="count-label">
                                    <i class="bi bi-plus-circle me-1"></i>Total
                                </div>
                                <p class="count-value text-success">{{ $laporan->jantan + $laporan->betina }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Keterangan -->
            @if($laporan->keterangan)
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-chat-text me-2"></i>Keterangan
                </div>
                <div class="info-value">{{ $laporan->keterangan }}</div>
            </div>
            @endif

            <!-- Foto Laporan -->
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-camera me-2"></i>Foto Laporan
                </div>
                @if($laporan->foto_laporan)
                    <button type="button" class="btn btn-outline-primary btn-photo" onclick="showPhotoModal('{{ Storage::url($laporan->foto_laporan) }}', 'Foto Laporan')">
                        <i class="bi bi-eye me-2"></i>Lihat Foto
                    </button>
                @else
                    <div class="photo-placeholder">
                        <i class="bi bi-image" style="font-size: 2rem;"></i>
                        <p class="mb-0 mt-2">Tidak ada foto laporan</p>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="info-section">
                @if(\Carbon\Carbon::parse($laporan->created_at)->gte(now()->subMinutes(30)) && $laporan->id_pengguna === null)
                    <div class="d-flex">
                        <a href="{{ route('peternak.laporan.edit', $laporan) }}" class="btn btn-warning me-2 rounded">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                        <button type="button" class="btn btn-danger rounded" onclick="showDeleteModal()">
                            <i class="bi bi-trash me-2"></i>Hapus
                        </button>
                    </div>
                @else
                    <div class="alert alert-info mb-0 d-flex align-items-center">
                        <i class="bi bi-info-circle me-2"></i>
                        <span>Laporan ini tidak dapat diedit atau dihapus karena sudah lebih dari 30 menit sejak pembuatan laporan/sudah divalidasi oleh petugas.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Card Validasi -->
    <div class="validation-card">
        @if($laporan->id_pengguna)
            <!-- Status Tervalidasi -->
            <div class="validation-status validation-validated">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success me-2" style="font-size: 1.5rem;"></i>
                    <h5 class="mb-0 text-success">Telah Divalidasi</h5>
                </div>
            </div>

            <!-- Divalidasi Oleh -->
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-person-check me-2"></i>Divalidasi Oleh
                </div>
                <div class="info-value">{{ $laporan->pengguna->nama ?? 'N/A' }}</div>
            </div>

            <!-- Tanggal Monitoring -->
            @if($laporan->tgl_monitoring)
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-calendar-check me-2"></i>Tanggal Monitoring
                </div>
                <div class="info-value">{{ date('d/m/Y H:i', strtotime($laporan->tgl_monitoring)) }}</div>
            </div>
            @endif

            <!-- Catatan Petugas -->
            @if($laporan->catatan_petugas)
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-clipboard-check me-2"></i>Catatan Petugas
                </div>
                <div class="info-value">{{ $laporan->catatan_petugas }}</div>
            </div>
            @endif

            <!-- Foto Monitoring -->
            <div class="info-section">
                <div class="info-label">
                    <i class="bi bi-camera-fill me-2"></i>Foto Monitoring
                </div>
                @if($laporan->foto_monitoring)
                    <button type="button" class="btn btn-outline-success btn-photo" onclick="showPhotoModal('{{ Storage::url($laporan->foto_monitoring) }}', 'Foto Monitoring')">
                        <i class="bi bi-eye me-2"></i>Lihat Foto Monitoring
                    </button>
                @else
                    <div class="photo-placeholder py-3">
                        <i class="bi bi-image"></i>
                        <small class="d-block mt-1">Tidak ada foto monitoring</small>
                    </div>
                @endif
            </div>

        @else
            <!-- Status Belum Divalidasi -->
            <div class="validation-status validation-pending">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle-fill text-warning me-2" style="font-size: 1.5rem;"></i>
                    <h5 class="mb-0 text-warning">Belum Divalidasi</h5>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal Foto -->
<div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoModalLabel">Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center modal-photo">
                <img src="" alt="" id="modalPhoto">
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
@if(\Carbon\Carbon::parse($laporan->created_at)->gte(now()->subMinutes(30)))
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Konfirmasi Hapus Laporan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus laporan ini?</p>
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <small>Data yang sudah dihapus tidak dapat dikembalikan!</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-2"></i>Batal
                </button>
                <form action="{{ route('peternak.laporan.destroy', $laporan) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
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

@endsection

@push('scripts')
<script>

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
    
function showDeleteModal() {
    const modalElement = document.getElementById('deleteModal');
    const modal = new bootstrap.Modal(modalElement, {
        backdrop: true,
        keyboard: true,
        focus: true
    });
    modal.show();
}

function showPhotoModal(photoUrl, title) {
    const modal = new bootstrap.Modal(document.getElementById('photoModal'));
    const modalPhoto = document.getElementById('modalPhoto');
    const modalTitle = document.getElementById('photoModalLabel');
    
    modalPhoto.src = photoUrl;
    modalPhoto.alt = title;
    modalTitle.textContent = title;
    
    modal.show();
}
    
    
</script>
@endpush