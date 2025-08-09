@extends('layouts.app')

@section('title', 'Edit Laporan')

@push('styles')
<style>
    .info-card {
        background: linear-gradient(135deg, #2c5aa0 0%, #1e3d72 100%);
        color: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 2rem;
    }
    
    .btn-primary {
        border: none;
        font-weight: 600;
    }
    
    .btn-secondary {
        font-weight: 600;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .population-item {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        padding: 1rem;
        text-align: center;
        backdrop-filter: blur(10px);
    }
    
    .population-number {
        font-size: 2rem;
        font-weight: bold;
        display: block;
    }
    
    .current-image {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .current-image img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    @media (max-width: 768px) {
        .form-card {
            padding: 1.5rem;
        }
        
        .info-card {
            padding: 1rem;
        }
        
        .population-number {
            font-size: 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-dark-emphasis">Edit Laporan</h1>
        <a href="{{ route('peternak.laporan.show', $laporan) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Detail
        </a>
    </div>

    <!-- Alert Peringatan -->
    <div class="alert alert-warning rounded-3">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Anda hanya dapat mengedit laporan selama 30 menit setelah laporan dibuat saja.
        <br>Pastikan data yang dimasukkan sudah benar sebelum menyimpan.
    </div>

    <!-- Info Populasi Saat Ini -->
    <div class="info-card">
        <h5 class="mb-3"><i class="bi bi-info-circle-fill me-2"></i>Populasi Sebelumnya</h5>
        <div class="row g-3">
            <div class="col-4">
                <div class="population-item">
                    <span class="population-number">{{ number_format($populasiJantan) }}</span>
                    <small>Jantan</small>
                </div>
            </div>
            <div class="col-4">
                <div class="population-item">
                    <span class="population-number">{{ number_format($populasiBetina) }}</span>
                    <small>Betina</small>
                </div>
            </div>
            <div class="col-4">
                <div class="population-item">
                    <span class="population-number">{{ number_format($totalPopulasi) }}</span>
                    <small>Total</small>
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

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('peternak.laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data" id="editLaporanForm">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <!-- Jenis Laporan -->
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label fw-bold me-2 mb-0">
                        <i class="bi bi-list me-2"></i>Jenis Laporan :
                    </label>
                    @php
                        $jenisTampil = $laporan->jenis_laporan;
                        if ($laporan->jenis_ternak === 'unggas_petelur' && $laporan->jenis_laporan === 'lahir') {
                            $jenisTampil = 'produksi_telur';
                        }
                    @endphp
                    <strong class="ms-1">{{ ucwords(str_replace('_', ' ', $jenisTampil)) }}</strong>
                    <input type="hidden" name="jenis_laporan" value="{{ $laporan->jenis_laporan }}">
                    @error('jenis_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                {{-- Tanggal Kejadian --}}
                <div class="mb-3">
                    <label for="tgl_kejadian" class="form-label fw-bold">
                        <i class="bi bi-calendar me-2"></i>Tanggal Kejadian
                    </label>
                    <input type="date" name="tgl_kejadian" id="tgl_kejadian" 
                           class="form-control @error('tgl_kejadian') is-invalid @enderror" 
                           value="{{ old('tgl_kejadian', \Carbon\Carbon::parse($laporan->tgl_kejadian)->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}" required>
                    @error('tgl_kejadian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>                

                @if($isUnggas)
                    <!-- Tentukan nilai default untuk edit -->
                    @php
                        $currentJenisLaporan = $laporan->jenis_laporan === 'lahir' && $laporan->jantan > 0 && $laporan->betina == 0 ? 'produksi_telur' : $laporan->jenis_laporan;
                        $currentJumlah = $laporan->jenis_laporan === 'lahir' && $laporan->jantan > 0 && $laporan->betina == 0 ? $laporan->jantan : $laporan->betina;
                    @endphp
                    <!-- Input untuk Unggas Petelur -->
                    <div class="col-md-12" id="jumlah-container">
                        <label for="jumlah" class="form-label fw-bold">
                            <i class="bi bi-egg me-2" id="jumlah-icon"></i>
                            <span id="jumlah-label">Jumlah</span>
                        </label>
                        <input type="number" name="jumlah" id="jumlah" 
                            class="form-control @error('jumlah') is-invalid @enderror" 
                            value="{{ old('jumlah', $currentJumlah) }}" 
                            min="1" required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hidden input untuk menyimpan jenis laporan yang sudah di-convert -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const jenisLaporanSelect = document.getElementById('jenis_laporan');
                            jenisLaporanSelect.value = '{{ $currentJenisLaporan }}';
                        });
                    </script>
                @else
                    <!-- Input untuk Ternak Biasa (Jantan & Betina) -->
                    <div class="row m-0 p-0">
                        <div class="col-md-6 mt-3">
                            <label for="jantan" class="form-label fw-bold">
                                <i class="bi bi-gender-male me-2"></i>Jumlah Jantan
                            </label>
                            <input type="number" name="jantan" id="jantan" 
                                class="form-control @error('jantan') is-invalid @enderror" 
                                value="{{ old('jantan', 0) }}" 
                                min="0" required>
                            @error('jantan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mt-3">
                            <label for="betina" class="form-label fw-bold">
                                <i class="bi bi-gender-female me-2"></i>Jumlah Betina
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
                    <label for="keterangan" class="form-label fw-bold">
                        <i class="bi bi-chat-text me-2"></i>Keterangan <small class="text-muted">(Opsional)</small>
                    </label>
                    <textarea name="keterangan" id="keterangan" 
                              class="form-control @error('keterangan') is-invalid @enderror" 
                              rows="4" placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Foto Laporan -->
                <div class="col-md-8">
                    <label for="foto_laporan" class="form-label fw-bold">
                        <i class="bi bi-camera me-2"></i>Foto Laporan <small class="text-muted">(Opsional)</small>
                    </label>
                    <input type="file" name="foto_laporan" id="foto_laporan" 
                           class="form-control @error('foto_laporan') is-invalid @enderror" 
                           accept="image/*">
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.
                    </small>
                    @error('foto_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Foto Saat Ini -->
                <div class="col-md-4">
                    @if($laporan->foto_laporan)
                    <label class="form-label fw-bold">Foto Saat Ini</label>
                    <div class="current-image">
                        <img src="{{ Storage::url($laporan->foto_laporan) }}" alt="Foto Laporan Saat Ini">
                    </div>
                    @endif
                </div>
            </div>

            <!-- Buttons -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('peternak.laporan.show', $laporan) }}" class="btn btn-secondary me-md-2">
                            <i class="bi bi-x me-2"></i>Batal
                        </a>
                        <button type="button" class="btn btn-primary" onclick="showUpdateConfirmModal()">
                            <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Update -->
<div class="modal fade" id="updateConfirmModal" tabindex="-1" aria-labelledby="updateConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateConfirmModalLabel">
                    <i class="bi bi-question-circle text-warning me-2"></i>Konfirmasi Perubahan Laporan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menyimpan perubahan laporan ini?</p>
                <div class="alert alert-info">
                    <small><i class="bi bi-info-circle me-1"></i>
                        Pastikan data yang dimasukkan sudah benar sebelum menyimpan.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" onclick="submitUpdateForm()">
                    <i class="bi bi-check me-2"></i>Ya, Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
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
    @if($isUnggas)
    // Script khusus untuk unggas petelur
    document.getElementById('jenis_laporan').addEventListener('change', function() {
        const jenisLaporan = this.value;
        const jumlahInput = document.getElementById('jumlah');
        const jumlahLabel = document.getElementById('jumlah-label');
        const jumlahIcon = document.getElementById('jumlah-icon');
        
        if (jenisLaporan === 'produksi_telur') {
            jumlahLabel.textContent = 'Jumlah Telur';
            jumlahIcon.className = 'bi bi-egg me-2';
            jumlahInput.removeAttribute('max');
            jumlahInput.min = '1';
        } else if (jenisLaporan && jenisLaporan !== 'produksi_telur') {
            jumlahLabel.textContent = 'Jumlah (Ekor)';
            jumlahIcon.className = 'bi bi-calculator me-2';
            jumlahInput.max = {{ number_format($populasiBetina) }};
            jumlahInput.min = '1';
        } else {
            jumlahLabel.textContent = 'Jumlah';
            jumlahIcon.className = 'bi bi-calculator me-2';
            jumlahInput.removeAttribute('max');
            jumlahInput.min = '1';
        }
    });
    @else
    // Script untuk ternak biasa (yang sudah ada)
    document.getElementById('jenis_laporan').addEventListener('change', function() {
        const jenisLaporan = this.value;
        const jantanInput = document.getElementById('jantan');
        const betinaInput = document.getElementById('betina');
        
        if (jenisLaporan && jenisLaporan !== 'lahir') {
            jantanInput.max = {{ number_format($populasiJantan) }};
            betinaInput.max = {{ number_format($populasiBetina) }};
        } else {
            jantanInput.removeAttribute('max');
            betinaInput.removeAttribute('max');
        }
    });
    @endif
    
    // Trigger validasi saat load
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('jenis_laporan').dispatchEvent(new Event('change'));
    });

    function showUpdateConfirmModal() {
        // Validasi form terlebih dahulu
        const form = document.getElementById('editLaporanForm');
        if (form.checkValidity()) {
            new bootstrap.Modal(document.getElementById('updateConfirmModal')).show();
        } else {
            form.reportValidity();
        }
    }

    function submitUpdateForm() {
        document.getElementById('editLaporanForm').submit();
    }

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
@endpush