@extends('layouts.app')

@section('title', 'Edit Laporan')

@push('styles')
<style>
    .info-card {
        background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        color: #8b4513;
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
    }
    
    .btn-outline-secondary {
        border-radius: 25px;
        padding: 12px 30px;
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
        background: rgba(139, 69, 19, 0.1);
        border-radius: 10px;
        padding: 1rem;
        text-align: center;
        backdrop-filter: blur(10px);
    }
    
    .population-number {
        font-size: 2rem;
        font-weight: bold;
        display: block;
        color: #8b4513;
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
        <h1 class="h3 mb-0 text-gray-800">Edit Laporan</h1>
        <a href="{{ route('peternak.laporan.show', $laporan) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail
        </a>
    </div>

    <!-- Alert Peringatan -->
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Anda hanya dapat mengedit laporan pada hari laporan dibuat.
        Pastikan data yang dimasukkan sudah benar sebelum menyimpan.
    </div>

    <!-- Info Populasi Saat Ini -->
    <div class="info-card">
        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Populasi Saat Ini</h5>
        <div class="row g-3">
            <div class="col-4">
                <div class="population-item">
                    <span class="population-number">{{ $detailBantuan->populasi_jantan_akhir }}</span>
                    <small>Jantan</small>
                </div>
            </div>
            <div class="col-4">
                <div class="population-item">
                    <span class="population-number">{{ $detailBantuan->populasi_betina_akhir }}</span>
                    <small>Betina</small>
                </div>
            </div>
            <div class="col-4">
                <div class="population-item">
                    <span class="population-number">{{ $detailBantuan->populasi_total_akhir }}</span>
                    <small>Total</small>
                </div>
            </div>
        </div>
        <div class="mt-3">
            <small><i class="fas fa-cow me-1"></i> {{ $detailBantuan->jenis_ternak }}</small>
            <small class="ms-3"><i class="fas fa-calendar me-1"></i> Tahun {{ $detailBantuan->tahun_anggaran }}</small>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('peternak.laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data" id="editLaporanForm">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <!-- Jenis Laporan -->
                <div class="col-md-6">
                    <label for="jenis_laporan" class="form-label fw-bold">
                        <i class="fas fa-list me-2"></i>Jenis Laporan
                    </label>
                    <select name="jenis_laporan" id="jenis_laporan" class="form-select @error('jenis_laporan') is-invalid @enderror" required>
                        <option value="">Pilih Jenis Laporan</option>
                        @if($isUnggas)
                            <option value="produksi_telur" {{ old('jenis_laporan') == 'produksi_telur' ? 'selected' : '' }}>Produksi Telur</option>
                            <option value="mati" {{ old('jenis_laporan') == 'mati' ? 'selected' : '' }}>Kematian</option>
                            <option value="hilang" {{ old('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Kehilangan</option>
                            <option value="dijual" {{ old('jenis_laporan') == 'dijual' ? 'selected' : '' }}>Penjualan</option>
                        @else
                            <option value="lahir" {{ old('jenis_laporan') == 'lahir' ? 'selected' : '' }}>Kelahiran</option>
                            <option value="mati" {{ old('jenis_laporan') == 'mati' ? 'selected' : '' }}>Kematian</option>
                            <option value="hilang" {{ old('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Kehilangan</option>
                            <option value="dijual" {{ old('jenis_laporan') == 'dijual' ? 'selected' : '' }}>Penjualan</option>
                        @endif
                    </select>
                    @error('jenis_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Kejadian -->
                <div class="col-md-6">
                    <label for="tgl_kejadian" class="form-label fw-bold">
                        <i class="fas fa-calendar me-2"></i>Tanggal Kejadian
                    </label>
                    <input type="date" name="tgl_kejadian" id="tgl_kejadian" 
                           class="form-control @error('tgl_kejadian') is-invalid @enderror" 
                           value="{{ old('tgl_kejadian', $laporan->tgl_kejadian) }}" 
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
                            <i class="fas fa-egg me-2" id="jumlah-icon"></i>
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
                    <div class="col-md-6">
                        <label for="jantan" class="form-label fw-bold">
                            <i class="fas fa-mars me-2"></i>Jumlah Jantan
                        </label>
                        <input type="number" name="jantan" id="jantan" 
                            class="form-control @error('jantan') is-invalid @enderror" 
                            value="{{ old('jantan', 0) }}" 
                            min="0" required>
                        @error('jantan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="betina" class="form-label fw-bold">
                            <i class="fas fa-venus me-2"></i>Jumlah Betina
                        </label>
                        <input type="number" name="betina" id="betina" 
                            class="form-control @error('betina') is-invalid @enderror" 
                            value="{{ old('betina', 0) }}" 
                            min="0" required>
                        @error('betina')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <!-- Keterangan -->
                <div class="col-12">
                    <label for="keterangan" class="form-label fw-bold">
                        <i class="fas fa-comment me-2"></i>Keterangan <small class="text-muted">(Opsional)</small>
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
                        <i class="fas fa-camera me-2"></i>Foto Laporan <small class="text-muted">(Opsional)</small>
                    </label>
                    <input type="file" name="foto_laporan" id="foto_laporan" 
                           class="form-control @error('foto_laporan') is-invalid @enderror" 
                           accept="image/*">
                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle me-1"></i>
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
                        <a href="{{ route('peternak.laporan.show', $laporan) }}" class="btn btn-outline-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="button" class="btn btn-primary" onclick="showUpdateConfirmModal()">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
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
                    <i class="fas fa-question-circle text-warning me-2"></i>Konfirmasi Perubahan Laporan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menyimpan perubahan laporan ini?</p>
                <div class="alert alert-info">
                    <small><i class="fas fa-info-circle me-1"></i>
                        Pastikan data yang dimasukkan sudah benar sebelum menyimpan.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" onclick="submitUpdateForm()">
                    <i class="fas fa-check me-2"></i>Ya, Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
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
            jumlahIcon.className = 'fas fa-egg me-2';
            jumlahInput.removeAttribute('max');
            jumlahInput.min = '1';
        } else if (jenisLaporan && jenisLaporan !== 'produksi_telur') {
            jumlahLabel.textContent = 'Jumlah (Ekor)';
            jumlahIcon.className = 'fas fa-calculator me-2';
            jumlahInput.max = {{ $detailBantuan->populasi_betina_akhir }};
            jumlahInput.min = '1';
        } else {
            jumlahLabel.textContent = 'Jumlah';
            jumlahIcon.className = 'fas fa-calculator me-2';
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
            jantanInput.max = {{ $detailBantuan->populasi_jantan_akhir }};
            betinaInput.max = {{ $detailBantuan->populasi_betina_akhir }};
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
</script>
@endpush