@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-4">
                <a href="{{ route('petugas.dashboard') }}" class="btn btn-outline-secondary me-md-2">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
                </a>
            </div>            
            <!-- Informasi Kelompok -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0 text-dark"><i class="bi bi-people-fill me-2"></i>Informasi Kelompok</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- Kolom-1 --}}
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 35%;">Nama Kelompok</td>
                                    <td style="width: 5%;">:</td>
                                    <td style="width: 60%;">{{ $laporan->detailBantuan->kelompok->nama_kelompok }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Alamat</td>
                                    <td>:</td>
                                    <td>{{ $laporan->detailBantuan->kelompok->alamat }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Desa</td>
                                    <td>:</td>
                                    <td>{{ $laporan->detailBantuan->kelompok->desa }}</td>
                                </tr>
                            </table>
                        </div>
                        {{-- Kolom-2 --}}
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 35%;">Kecamatan</td>
                                    <td style="width: 5%;">:</td>
                                    <td style="width: 60%;">{{ $laporan->detailBantuan->kelompok->kecamatan }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jenis Ternak</td>
                                    <td>:</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $laporan->detailBantuan->jenis_ternak)) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tahun Anggaran</td>
                                    <td>:</td>
                                    <td>{{ $laporan->detailBantuan->tahun_anggaran }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Populasi Awal -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="fw-bold text-muted">Populasi Awal:</h6>
                            @if($laporan->detailBantuan->jenis_ternak === 'unggas_petelur')
                                <span class="badge bg-info fs-6">{{ $laporan->detailBantuan->populasi_awal_betina }} ekor</span>
                            @else
                                <span class="badge bg-info fs-6 me-2 text-dark">Jantan: {{ $laporan->detailBantuan->populasi_awal_jantan }}</span>
                                <span class="badge bg-info fs-6 me-2 text-dark">Betina: {{ $laporan->detailBantuan->populasi_awal_betina }}</span>
                                <span class="badge bg-success fs-6">Total: {{ $laporan->detailBantuan->total_populasi_awal }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Laporan -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0 text-dark"><i class="bi bi-file-earmark-text-fill me-2"></i>Detail Laporan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 35%;">Tanggal Laporan</td>
                                    <td style="width: 5%;">:</td>
                                    <td style="width: 60%;">{{ \Carbon\Carbon::parse($laporan->tgl_laporan)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Kejadian</td>
                                    <td>:</td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tgl_kejadian)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jenis Laporan</td>
                                    <td>:</td>
                                    <td>
                                        @if($laporan->detailBantuan->jenis_ternak === 'unggas_petelur' && $laporan->jenis_laporan === 'lahir')
                                            <span class="badge fs-6 bg-primary">Produksi Telur</span>
                                        @else
                                            <span class="badge fs-6 bg-primary">{{ ucfirst($laporan->jenis_laporan) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Pelapor</td>
                                    <td>:</td>
                                    <td>{{ $laporan->peternak->pengguna->nama }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <!-- Perkembangan -->
                            <h6 class="fw-bold text-muted">Perkembangan yang Dilaporkan:</h6>
                            @if($laporan->detailBantuan->jenis_ternak === 'unggas_petelur')
                                @if($laporan->jenis_laporan === 'lahir')
                                    <span class="badge bg-warning fs-6">{{ $laporan->jantan }} butir</span>
                                @else
                                    <span class="badge bg-danger fs-6">{{ $laporan->betina }} ekor</span>
                                @endif
                            @else
                                <span class="badge bg-info fs-6 me-2 text-dark">Jantan: {{ $laporan->jantan }}</span>
                                <span class="badge bg-info fs-6 me-2 text-dark">Betina: {{ $laporan->betina }}</span>
                                <span class="badge bg-success fs-6">Total: {{ $laporan->jantan + $laporan->betina }}</span>
                            @endif
                            
                            <!-- Populasi Saat Ini -->
                            <h6 class="fw-bold text-muted mt-3">Populasi Sebelum Pelaporan:</h6>
                            @if($laporan->detailBantuan->jenis_ternak === 'unggas_petelur')
                                <span class="badge bg-success fs-6 me-2">Total Populasi: {{ $populasi_betina }}</span>
                                <span class="badge bg-success fs-6">Total Produksi Telur: {{ $populasi_jantan }}</span>
                            @else
                                <span class="badge bg-info fs-6 me-2 text-dark">Jantan: {{ $populasi_jantan }}</span>
                                <span class="badge bg-info fs-6 me-2 text-dark">Betina: {{ $populasi_betina }}</span>
                                <span class="badge bg-success fs-6">Total: {{ $total_populasi }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Keterangan -->
                    @if($laporan->keterangan)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="fw-bold text-muted">Keterangan:</h6>
                            <p class="text-muted">{{ $laporan->keterangan }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Foto Laporan -->
                    @if($laporan->foto_laporan)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="fw-bold text-muted">Foto Laporan:</h6>
                            <img src="{{ Storage::url($laporan->foto_laporan) }}" class="img-fluid rounded" style="max-width: 300px;" alt="Foto Laporan">
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Form Validasi -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 text-dark"><i class="bi bi-check-circle-fill me-2"></i>Validasi Laporan</h5>
                </div>
                <div class="card-body">
                    @if($laporan->tgl_monitoring)
                        <!-- Laporan sudah divalidasi -->
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Laporan ini telah divalidasi pada {{ \Carbon\Carbon::parse($laporan->tgl_monitoring)->format('d/m/Y H:i') }}
                            @if($laporan->pengguna)
                                oleh {{ $laporan->pengguna->nama }}
                            @endif
                        </div>
                        
                        @if($laporan->foto_monitoring)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Monitoring:</label><br>
                            <img src="{{ Storage::url($laporan->foto_monitoring) }}" class="img-fluid rounded" style="max-width: 300px;" alt="Foto Monitoring">
                        </div>
                        @endif
                        
                        @if($laporan->catatan_petugas)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan Petugas:</label>
                            <p class="text-muted">{{ $laporan->catatan_petugas }}</p>
                        </div>
                        @endif
                    @else
                        <!-- Form validasi -->
                        <form method="POST" action="{{ route('petugas.validasi-laporan.store', $laporan) }}" enctype="multipart/form-data" id="validasiForm">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Apakah laporan perkembangan sudah sesuai?</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="laporan_sesuai" id="sesuai" value="1" {{ old('laporan_sesuai') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success" for="sesuai">
                                        <i class="bi bi-check-lg me-1"></i>Ya, sudah sesuai
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="laporan_sesuai" id="tidakSesuai" value="0" {{ old('laporan_sesuai') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger" for="tidakSesuai">
                                        <i class="bi bi-x-lg me-1"></i>Tidak, perlu koreksi
                                    </label>
                                </div>
                                @error('laporan_sesuai')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Form koreksi (hidden by default) -->
                            <div id="formKoreksi" class="border rounded p-3 mb-3" style="display: none; background-color: #fff3cd;">
                                <h6 class="fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i>Koreksi Data</h6>
                                
                                @if($laporan->detailBantuan->jenis_ternak === 'unggas_petelur')
                                    @if($laporan->jenis_laporan === 'lahir')
                                        <div class="mb-3">
                                            <label for="jumlah_produksi" class="form-label">Jumlah Produksi Telur (butir)</label>
                                            <input type="number" class="form-control" id="jumlah_produksi" name="jumlah_produksi" min="0" value="{{ old('jumlah_produksi') }}">
                                            @error('jumlah_produksi')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @else
                                        <div class="mb-3">
                                            <label for="jumlah_ekor" class="form-label">Jumlah (ekor)</label>
                                            <input type="number" class="form-control" id="jumlah_ekor" name="jumlah_ekor" min="0" max="{{ $laporan->detailBantuan->populasi_akhir_betina }}" value="{{ old('jumlah_ekor') }}">
                                            <small class="text-muted">Maksimal: {{ $populasi_betina }} ekor</small>
                                            @error('jumlah_ekor')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endif
                                @else
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="jumlah_jantan" class="form-label">Jumlah Jantan</label>
                                            <input type="number" class="form-control" id="jumlah_jantan" name="jumlah_jantan" min="0" 
                                                @if($laporan->jenis_laporan !== 'lahir') max="{{ $populasi_jantan }}" @endif
                                                value="{{ old('jumlah_jantan') }}">
                                            @if($laporan->jenis_laporan !== 'lahir')
                                                <small class="text-muted">Maksimal: {{ $populasi_jantan }}</small>
                                            @endif
                                            @error('jumlah_jantan')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="jumlah_betina" class="form-label">Jumlah Betina</label>
                                            <input type="number" class="form-control" id="jumlah_betina" name="jumlah_betina" min="0"
                                                @if($laporan->jenis_laporan !== 'lahir') max="{{ $populasi_betina }}" @endif
                                                value="{{ old('jumlah_betina') }}">
                                            @if($laporan->jenis_laporan !== 'lahir')
                                                <small class="text-muted">Maksimal: {{ $populasi_betina }}</small>
                                            @endif
                                            @error('jumlah_betina')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="foto_monitoring" class="form-label">Foto Monitoring</label>
                                <input type="file" class="form-control" id="foto_monitoring" name="foto_monitoring" accept="image/*">
                                <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                                @error('foto_monitoring')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="catatan_petugas" class="form-label">Catatan Petugas</label>
                                <textarea class="form-control" id="catatan_petugas" name="catatan_petugas" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('catatan_petugas') }}</textarea>
                                @error('catatan_petugas')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#konfirmasiModal">
                                    <i class="bi bi-check-lg me-1"></i>Validasi Laporan Ini
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="konfirmasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Validasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin memvalidasi laporan ini?</p>
                <small class="text-muted">Setelah divalidasi, data tidak dapat diubah lagi.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="document.getElementById('validasiForm').submit();">
                    Ya, Validasi
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const radioSesuai = document.getElementById('sesuai');
    const radioTidakSesuai = document.getElementById('tidakSesuai');
    const formKoreksi = document.getElementById('formKoreksi');
    
    function toggleFormKoreksi() {
        if (radioTidakSesuai.checked) {
            formKoreksi.style.display = 'block';
        } else {
            formKoreksi.style.display = 'none';
        }
    }
    
    radioSesuai.addEventListener('change', toggleFormKoreksi);
    radioTidakSesuai.addEventListener('change', toggleFormKoreksi);
    
    // Check on page load if "tidak sesuai" was previously selected
    if (radioTidakSesuai.checked) {
        formKoreksi.style.display = 'block';
    }
});
</script>
@endpush