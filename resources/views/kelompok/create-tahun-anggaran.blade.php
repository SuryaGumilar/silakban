@extends('layouts.app')

@section('title', 'Tambah Tahun Anggaran - ' . $kelompok->nama_kelompok)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tambah Tahun Anggaran Baru - {{ $kelompok->nama_kelompok }}</h5>
                </div>
                <div class="card-body">
                    <form id="tahunAnggaranForm" action="{{ route('kelompok.store-tahun-anggaran', $kelompok->id_kelompok) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tahun_anggaran" class="form-label">Tahun Anggaran</label>
                                    <input type="number" class="form-control @error('tahun_anggaran') is-invalid @enderror" 
                                           id="tahun_anggaran" name="tahun_anggaran" value="{{ old('tahun_anggaran') }}" 
                                           min="2000" max="{{ date('Y') + 10 }}" required>
                                    @if(count($existingYears) > 0)
                                    <div class="form-text">Tahun yang sudah ada: {{ implode(', ', $existingYears) }}</div>
                                    @endif
                                    @error('tahun_anggaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sumber_dana" class="form-label">Sumber Dana</label>
                                    <input type="text" class="form-control @error('sumber_dana') is-invalid @enderror" 
                                           id="sumber_dana" name="sumber_dana" value="{{ old('sumber_dana') }}" required>
                                    @error('sumber_dana')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor_proposal" class="form-label">Nomor Proposal</label>
                                    <input type="text" class="form-control @error('nomor_proposal') is-invalid @enderror" 
                                           id="nomor_proposal" name="nomor_proposal" value="{{ old('nomor_proposal') }}" required>
                                    @error('nomor_proposal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_proposal" class="form-label">Tanggal Proposal</label>
                                    <input type="date" class="form-control @error('tgl_proposal') is-invalid @enderror" 
                                           id="tgl_proposal" name="tgl_proposal" value="{{ old('tgl_proposal') }}" required>
                                    @error('tgl_proposal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nphd" class="form-label">NPHD</label>
                                    <input type="text" class="form-control @error('nphd') is-invalid @enderror" 
                                           id="nphd" name="nphd" value="{{ old('nphd') }}" required>
                                    @error('nphd')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor_nphd" class="form-label">Nomor NPHD</label>
                                    <input type="text" class="form-control @error('nomor_nphd') is-invalid @enderror" 
                                           id="nomor_nphd" name="nomor_nphd" value="{{ old('nomor_nphd') }}" required>
                                    @error('nomor_nphd')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor_ba_serah_terima" class="form-label">Nomor BA Serah Terima</label>
                                    <input type="text" class="form-control @error('nomor_ba_serah_terima') is-invalid @enderror" 
                                           id="nomor_ba_serah_terima" name="nomor_ba_serah_terima" value="{{ old('nomor_ba_serah_terima') }}" required>
                                    @error('nomor_ba_serah_terima')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_ba_serah_terima" class="form-label">Tanggal BA Serah Terima</label>
                                    <input type="date" class="form-control @error('tgl_ba_serah_terima') is-invalid @enderror" 
                                           id="tgl_ba_serah_terima" name="tgl_ba_serah_terima" value="{{ old('tgl_ba_serah_terima') }}" required>
                                    @error('tgl_ba_serah_terima')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_ternak" class="form-label">Jenis Ternak</label>
                                    <select class="form-select @error('jenis_ternak') is-invalid @enderror" 
                                            id="jenis_ternak" name="jenis_ternak" required onchange="togglePopulasiFields()">
                                        <option value="">Pilih Jenis Ternak</option>
                                        <option value="sapi" {{ old('jenis_ternak') == 'sapi' ? 'selected' : '' }}>Sapi</option>
                                        <option value="sapi_perah" {{ old('jenis_ternak') == 'sapi_perah' ? 'selected' : '' }}>Sapi Perah</option>
                                        <option value="kerbau" {{ old('jenis_ternak') == 'kerbau' ? 'selected' : '' }}>Kerbau</option>
                                        <option value="domba" {{ old('jenis_ternak') == 'domba' ? 'selected' : '' }}>Domba</option>
                                        <option value="kambing" {{ old('jenis_ternak') == 'kambing' ? 'selected' : '' }}>Kambing</option>
                                        <option value="unggas_petelur" {{ old('jenis_ternak') == 'unggas_petelur' ? 'selected' : '' }}>Unggas Petelur</option>
                                    </select>
                                    @error('jenis_ternak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row" id="populasiFields">
                            <div class="col-md-6" id="populasiJantanField">
                                <div class="mb-3">
                                    <label for="populasi_awal_jantan" class="form-label">Populasi Awal Jantan</label>
                                    <input type="number" class="form-control @error('populasi_awal_jantan') is-invalid @enderror" 
                                           id="populasi_awal_jantan" name="populasi_awal_jantan" value="{{ old('populasi_awal_jantan') }}" min="0">
                                    @error('populasi_awal_jantan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="populasi_awal_betina" class="form-label" id="populasiBetinaLabel">Populasi Awal Betina</label>
                                    <input type="number" class="form-control @error('populasi_awal_betina') is-invalid @enderror" 
                                           id="populasi_awal_betina" name="populasi_awal_betina" value="{{ old('populasi_awal_betina') }}" min="0" required>
                                    @error('populasi_awal_betina')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('kelompok.show', $kelompok->id_kelompok) }}" class="btn btn-secondary">Kembali</a>
                            <button type="button" class="btn btn-primary" onclick="confirmTambah()">Tambah Tahun Anggaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Tambah Tahun Anggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menambah tahun anggaran baru untuk kelompok ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('tahunAnggaranForm').submit()">Ya, Tambah</button>
            </div>
        </div>
    </div>
</div>

<script>
function togglePopulasiFields() {
    const jenisTermak = document.getElementById('jenis_ternak').value;
    const populasiJantanField = document.getElementById('populasiJantanField');
    const populasiJantanInput = document.getElementById('populasi_awal_jantan');
    const populasiBetinaLabel = document.getElementById('populasiBetinaLabel');
    
    if (jenisTermak === 'unggas_petelur') {
        populasiJantanField.style.display = 'none';
        populasiJantanInput.required = false;
        populasiJantanInput.value = 0;
        populasiBetinaLabel.textContent = 'Populasi Awal';
    } else {
        populasiJantanField.style.display = 'block';
        populasiJantanInput.required = true;
        populasiBetinaLabel.textContent = 'Populasi Awal Betina';
    }
}

function confirmTambah() {
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePopulasiFields();
});
</script>
@endsection