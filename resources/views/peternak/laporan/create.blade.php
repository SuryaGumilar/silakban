@extends('layouts.app')

@section('title', 'Buat Laporan Baru')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #2c5aa0 0%, #1e3d72 100%);
        color: white;
        border-radius: 0.5rem;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    .info-card {
        background: linear-gradient(135deg, #2c5aa0 0%, #1e3d72 100%);
        color: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 2.5rem;
        border: none;
    }
    
    .btn-primary {
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-outline-secondary {
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-2px);
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 12px 15px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        transform: translateY(-1px);
    }
    
    .form-label {
        color: #495057;
        margin-bottom: 0.75rem;
    }
    
    .population-item {
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .population-number {
        font-size: 2rem;
        font-weight: bold;
        display: block;
    }
    
    .population-label {
        /* font-size: 0.9rem; */
        opacity: 0.9;
    }
    
    .section-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .icon-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    
    .modal-header {
        border-bottom: 1px solid #e9ecef;
        padding: 1.5rem;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-card {
            padding: 1.5rem;
        }
        
        .info-card {
            padding: 1.5rem;
        }
        
        .population-number {
            font-size: 2rem;
        }
        
        .population-item {
            padding: 1rem;
        }
        
        .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .d-md-flex {
            flex-direction: column-reverse;
        }
    }
    
    @media (max-width: 576px) {
        .population-number {
            font-size: 1.5rem;
        }
        
        .col-4 {
            margin-bottom: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 py-4">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="h3 mb-2">
                    <i class="bi bi-plus-circle-fill me-2"></i>Buat Laporan Baru
                </h1>
                <p class="mb-0 opacity-75">Buat laporan kegiatan ternak Anda</p>
            </div>
            <a href="{{ route('peternak.dashboard') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Info Populasi -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="info-card">
                    <h5 class="mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>Populasi Saat Ini
                    </h5>
                    <div class="row g-3">
                        <div class="col-lg-4 col-md-4 col-4">
                            <div class="population-item">
                                <span class="population-number">{{ number_format($populasiJantan) }}</span>
                                <div class="population-label">Jantan</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-4">
                            <div class="population-item">
                                <span class="population-number">{{ number_format($populasiBetina) }}</span>
                                <div class="population-label">Betina</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-4">
                            <div class="population-item">
                                <span class="population-number">{{ number_format($totalPopulasi) }}</span>
                                <div class="population-label">Total</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top border-light border-opacity-25">
                        <div class="row">
                            <div class="col-md-6">
                                <span class="opacity-75">
                                    <i class="bi bi-tag-fill me-1"></i>Jenis Ternak : {{ ucwords(str_replace('_', ' ', $detailBantuan->jenis_ternak)) }}
                                </span>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span class="opacity-75">
                                    <i class="bi bi-calendar-event me-1"></i>Tahun Anggaran : {{ $detailBantuan->tahun_anggaran }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Laporan -->
        <div class="col-12">
            <div class="card border-0 shadow-sm form-card">
                <form action="{{ route('peternak.laporan.store') }}" method="POST" enctype="multipart/form-data" id="laporanForm">
                    @csrf
                    
                    <h5 class="section-title">
                        <i class="bi bi-file-earmark-text me-2"></i>Detail Laporan
                    </h5>
                    
                    <div class="row g-4">
                        <!-- Jenis Laporan -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jenis_laporan" class="form-label fw-semibold">
                                    <div class="icon-label">
                                        <i class="bi bi-list-ul text-primary"></i>
                                        <span>Jenis Laporan</span>
                                        <span class="text-danger">*</span>
                                    </div>
                                </label>
                                <select name="jenis_laporan" id="jenis_laporan" class="form-select @error('jenis_laporan') is-invalid @enderror" required>
                                    <option value="">Pilih Jenis Laporan</option>
                                    @if($isUnggas)
                                        <option value="produksi_telur" {{ old('jenis_laporan') == 'produksi_telur' ? 'selected' : '' }}>Produksi Telur</option>
                                        <option value="mati" {{ old('jenis_laporan') == 'mati' ? 'selected' : '' }}>Mati</option>
                                        <option value="hilang" {{ old('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                                        <option value="dijual" {{ old('jenis_laporan') == 'dijual' ? 'selected' : '' }}>Dijual</option>
                                    @else
                                        <option value="lahir" {{ old('jenis_laporan') == 'lahir' ? 'selected' : '' }}>Lahir</option>
                                        <option value="mati" {{ old('jenis_laporan') == 'mati' ? 'selected' : '' }}>Mati</option>
                                        <option value="hilang" {{ old('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                                        <option value="dijual" {{ old('jenis_laporan') == 'dijual' ? 'selected' : '' }}>Dijual</option>
                                    @endif
                                </select>
                                @error('jenis_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tanggal Kejadian -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tgl_kejadian" class="form-label fw-semibold">
                                    <div class="icon-label">
                                        <i class="bi bi-calendar-date text-primary"></i>
                                        <span>Tanggal Kejadian</span>
                                        <span class="text-danger">*</span>
                                    </div>
                                </label>
                                <input type="date" name="tgl_kejadian" id="tgl_kejadian" 
                                       class="form-control @error('tgl_kejadian') is-invalid @enderror" 
                                       value="{{ old('tgl_kejadian') }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('tgl_kejadian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if($isUnggas)
                            <!-- Input untuk Unggas Petelur -->
                            <div class="col-12" id="jumlah-container">
                                <div class="form-group">
                                    <label for="jumlah" class="form-label fw-semibold">
                                        <div class="icon-label">
                                            <i class="bi bi-egg-fill text-primary" id="jumlah-icon"></i>
                                            <span id="jumlah-label">Jumlah</span>
                                            <span class="text-danger">*</span>
                                        </div>
                                    </label>
                                    <input type="number" name="jumlah" id="jumlah" 
                                        class="form-control @error('jumlah') is-invalid @enderror" 
                                        value="{{ old('jumlah', 0) }}" 
                                        min="1" required>
                                    @error('jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @else
                            <!-- Input untuk Ternak Biasa (Jantan & Betina) -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jantan" class="form-label fw-semibold">
                                        <div class="icon-label">
                                            <i class="bi bi-gender-male text-primary"></i>
                                            <span>Jumlah Jantan</span>
                                            <span class="text-danger">*</span>
                                        </div>
                                    </label>
                                    <input type="number" name="jantan" id="jantan" 
                                        class="form-control @error('jantan') is-invalid @enderror" 
                                        value="{{ old('jantan', 0) }}" 
                                        min="0" required>
                                    @error('jantan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="betina" class="form-label fw-semibold">
                                        <div class="icon-label">
                                            <i class="bi bi-gender-female text-primary"></i>
                                            <span>Jumlah Betina</span>
                                            <span class="text-danger">*</span>
                                        </div>
                                    </label>
                                    <input type="number" name="betina" id="betina" 
                                        class="form-control @error('betina') is-invalid @enderror" 
                                        value="{{ old('betina', 0) }}" 
                                        min="0" required>
                                    @error('betina')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Keterangan -->
                        <div class="col-12">
                            <div class="form-group">
                                <label for="keterangan" class="form-label fw-semibold">
                                    <div class="icon-label">
                                        <i class="bi bi-chat-left-text text-primary"></i>
                                        <span>Keterangan</span>
                                        <small class="text-muted ms-1">(Opsional)</small>
                                    </div>
                                </label>
                                <textarea name="keterangan" id="keterangan" 
                                          class="form-control @error('keterangan') is-invalid @enderror" 
                                          rows="4" placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Foto Laporan -->
                        <div class="col-12">
                            <div class="form-group">
                                <label for="foto_laporan" class="form-label fw-semibold">
                                    <div class="icon-label">
                                        <i class="bi bi-camera-fill text-primary"></i>
                                        <span>Foto Laporan</span>
                                        <small class="text-muted ms-1">(Opsional)</small>
                                    </div>
                                </label>
                                <input type="file" name="foto_laporan" id="foto_laporan" 
                                       class="form-control @error('foto_laporan') is-invalid @enderror" 
                                       accept="image/*">
                                <div class="form-text">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    Format: JPG, PNG. Maksimal 2MB.
                                </div>
                                @error('foto_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('peternak.dashboard') }}" class="btn btn-outline-secondary me-md-2">
                                    <i class="bi bi-x-lg me-2"></i>Batal
                                </a>
                                <button type="button" class="btn btn-primary" id="submitButton">
                                    <i class="bi bi-save-fill me-2"></i>Simpan Laporan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">
                    <i class="bi bi-question-circle-fill text-warning me-2"></i>Konfirmasi Simpan Laporan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Apakah Anda yakin ingin menyimpan laporan ini?</p>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <small>Laporan hanya dapat diedit atau dihapus selama 30 menit saja setelah laporan dibuat.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" id="confirmSubmit">
                    <i class="bi bi-check2-circle me-2"></i>Ya, Simpan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('laporanForm');
    const submitButton = document.getElementById('submitButton');
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    const confirmSubmit = document.getElementById('confirmSubmit');
    
    @if($isUnggas)
    // Script khusus untuk unggas petelur
    const jenisLaporanSelect = document.getElementById('jenis_laporan');
    const jumlahInput = document.getElementById('jumlah');
    const jumlahLabel = document.getElementById('jumlah-label');
    const jumlahIcon = document.getElementById('jumlah-icon');
    
    jenisLaporanSelect.addEventListener('change', function() {
        const jenisLaporan = this.value;
        
        if (jenisLaporan === 'produksi_telur') {
            jumlahLabel.textContent = 'Jumlah Telur';
            jumlahIcon.className = 'bi bi-egg-fill text-primary';
            jumlahInput.removeAttribute('max');
            jumlahInput.min = '1';
        } else if (jenisLaporan && jenisLaporan !== 'produksi_telur') {
            jumlahLabel.textContent = 'Jumlah (Ekor)';
            jumlahIcon.className = 'bi bi-calculator-fill text-primary';
            jumlahInput.max = {{ number_format($populasiBetina) }};
            jumlahInput.min = '1';
        } else {
            jumlahLabel.textContent = 'Jumlah';
            jumlahIcon.className = 'bi bi-calculator-fill text-primary';
            jumlahInput.removeAttribute('max');
            jumlahInput.min = '1';
        }
    });
    
    // Trigger change event on load
    jenisLaporanSelect.dispatchEvent(new Event('change'));
    @else
    // Script untuk ternak biasa
    const jenisLaporanSelect = document.getElementById('jenis_laporan');
    const jantanInput = document.getElementById('jantan');
    const betinaInput = document.getElementById('betina');
    
    jenisLaporanSelect.addEventListener('change', function() {
        const jenisLaporan = this.value;
        
        if (jenisLaporan && jenisLaporan !== 'lahir') {
            jantanInput.max = {{ number_format($populasiJantan) }};
            betinaInput.max = {{ number_format($populasiBetina) }};
        } else {
            jantanInput.removeAttribute('max');
            betinaInput.removeAttribute('max');
        }
    });
    
    // Trigger change event on load
    jenisLaporanSelect.dispatchEvent(new Event('change'));
    @endif
    
    // Handle submit button click
    submitButton.addEventListener('click', function() {
        if (form.checkValidity()) {
            confirmModal.show();
        } else {
            form.reportValidity();
        }
    });
    
    // Handle confirm submit
    confirmSubmit.addEventListener('click', function() {
        form.submit();
    });
});
</script>
@endpush