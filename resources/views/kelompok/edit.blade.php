@extends('layouts.app')

@section('title', 'Edit Kelompok - ' . $kelompok->nama_kelompok)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Profil Kelompok: {{ $kelompok->nama_kelompok }}</h5>
                </div>
                <div class="card-body">
                    <form id="editForm" action="{{ route('kelompok.update', $kelompok->id_kelompok) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_kelompok" class="form-label">Nama Kelompok</label>
                                    <input type="text" class="form-control @error('nama_kelompok') is-invalid @enderror" 
                                           id="nama_kelompok" name="nama_kelompok" value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}" required>
                                    @error('nama_kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kecamatan" class="form-label">Kecamatan</label>
                                    <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" 
                                           id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $kelompok->kecamatan) }}" required>
                                    @error('kecamatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="desa" class="form-label">Desa</label>
                                    <input type="text" class="form-control @error('desa') is-invalid @enderror" 
                                           id="desa" name="desa" value="{{ old('desa', $kelompok->desa) }}" required>
                                    @error('desa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sk_pembentukan" class="form-label">SK Pembentukan</label>
                                    <input type="text" class="form-control @error('sk_pembentukan') is-invalid @enderror" 
                                           id="sk_pembentukan" name="sk_pembentukan" value="{{ old('sk_pembentukan', $kelompok->sk_pembentukan) }}" required>
                                    @error('sk_pembentukan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pembentukan" class="form-label">Tanggal Pembentukan</label>
                                    <input type="date" class="form-control @error('tgl_pembentukan') is-invalid @enderror" 
                                           id="tgl_pembentukan" name="tgl_pembentukan" value="{{ old('tgl_pembentukan', $kelompok->tgl_pembentukan->format('Y-m-d')) }}" required>
                                    @error('tgl_pembentukan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      id="alamat" name="alamat" rows="3" required>{{ old('alamat', $kelompok->alamat) }}</textarea>
                            @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <!-- Anggota Kelompok -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-primary mb-0">Anggota Kelompok</h6>
                                <button type="button" class="btn btn-success btn-sm" onclick="addAnggotaInput()">
                                    <i class="bi bi-plus-lg"></i> Tambah Anggota
                                </button>
                            </div>

                            <!-- Anggota yang sudah ada -->
                            @if($kelompok->anggotaKelompok->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">Anggota Saat Ini:</label>
                                @foreach($kelompok->anggotaKelompok as $anggota)
                                <div class="d-flex align-items-center mb-2">
                                    <input type="text" class="form-control me-2" value="{{ $anggota->nama_anggota }}" readonly>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDeleteAnggota({{ $anggota->id_anggota_kelompok }}, '{{ $anggota->nama_anggota }}')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            <!-- Input untuk anggota baru -->
                            <div id="anggotaBaruContainer">
                                <label class="form-label">Tambah Anggota Baru:</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('kelompok.show', $kelompok->id_kelompok) }}" class="btn btn-secondary">Kembali</a>
                            <button type="button" class="btn btn-primary" onclick="confirmEdit()">Update Kelompok</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin memperbarui data kelompok ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('editForm').submit()">Ya, Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Anggota -->
<div class="modal fade" id="deleteAnggotaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus anggota <strong id="anggotaName"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteAnggotaForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let anggotaCounter = 0;

function addAnggotaInput() {
    anggotaCounter++;
    const container = document.getElementById('anggotaBaruContainer');
    const inputDiv = document.createElement('div');
    inputDiv.className = 'd-flex align-items-center mb-2';
    inputDiv.innerHTML = `
        <input type="text" class="form-control me-2" name="anggota_baru[]" placeholder="Nama anggota baru">
        <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">
            <i class="bi bi-trash-fill"></i>
        </button>
    `;
    container.appendChild(inputDiv);
}

function confirmEdit() {
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function confirmDeleteAnggota(id, name) {
    document.getElementById('anggotaName').textContent = name;
    document.getElementById('deleteAnggotaForm').action = `/anggota/${id}`;
    new bootstrap.Modal(document.getElementById('deleteAnggotaModal')).show();
}
</script>
@endsection