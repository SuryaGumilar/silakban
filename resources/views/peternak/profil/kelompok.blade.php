@extends('layouts.app')

@section('title', 'Profil Kelompok')

@section('content')
<div class="min-vh-100 bg-light">
    <div class="container py-4">
        <!-- Header -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-12 col-md-8">
                        <h1 class="h2 fw-bold text-dark mb-1">{{ $kelompok->nama_kelompok }}</h1>
                        <p class="text-muted mb-0">Kelompok Ternak</p>
                    </div>
                    <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                        <button onclick="openEditKelompokModal()" class="btn btn-success">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Kelompok
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Informasi Kelompok -->
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Informasi Kelompok</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Nama Kelompok</label>
                                <p class="fw-medium text-dark mb-0">{{ $kelompok->nama_kelompok }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Kecamatan</label>
                                <p class="fw-medium text-dark mb-0">{{ $kelompok->kecamatan ?: '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Desa</label>
                                <p class="fw-medium text-dark mb-0">{{ $kelompok->desa ?: '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Alamat</label>
                                <p class="fw-medium text-dark mb-0">{{ $kelompok->alamat ?: '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Ketua</label>
                                <p class="fw-medium text-dark mb-0">{{ $pengurus['ketua']->nama ?? '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Sekretaris</label>
                                <p class="fw-medium text-dark mb-0">{{ $pengurus['sekretaris']->nama ?? '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Bendahara</label>
                                <p class="fw-medium text-dark mb-0">{{ $pengurus['bendahara']->nama ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen Kelompok -->
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Dokumen Kelompok</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">SK Pembentukan</label>
                                <p class="fw-medium text-dark mb-0">{{ $kelompok->sk_pembentukan ?: '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Tanggal Pembentukan</label>
                                <p class="fw-medium text-dark mb-0">
                                    {{ $kelompok->tgl_pembentukan ? $kelompok->tgl_pembentukan->translatedFormat('d F Y') : '-' }}
                                </p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Jenis Ternak</label>
                                <p class="fw-medium text-dark mb-0">
                                    {{ $detailBantuan ? ucwords(str_replace('_', ' ', $detailBantuan->jenis_ternak)) : '-' }}
                                </p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium text-muted">Populasi Awal</label>
                                @if($detailBantuan)
                                    @if($detailBantuan->jenis_ternak == 'unggas_petelur')
                                        <p class="fw-medium text-dark mb-0">
                                            {{ number_format($detailBantuan->populasi_awal_betina) }} ekor
                                        </p>
                                    @else
                                        <p class="fw-medium text-dark mb-0">
                                            Betina: {{ number_format($detailBantuan->populasi_awal_betina) }} ekor<br>
                                            Jantan: {{ number_format($detailBantuan->populasi_awal_jantan) }} ekor<br>
                                            <strong>Total: {{ number_format($detailBantuan->total_populasi_awal) }} ekor</strong>
                                        </p>
                                    @endif
                                @else
                                    <p class="fw-medium text-dark mb-0">-</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Anggota -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <h5 class="card-title fw-semibold mb-3 mb-md-0">Daftar Anggota Kelompok</h5>
                    <button onclick="openTambahAnggotaModal()" class="btn btn-success">
                        <i class="bi bi-plus-lg me-2"></i>
                        Tambah Anggota
                    </button>
                </div>

                @if($anggotaKelompok->count() > 0)
                    <!-- Mobile View -->
                    <div class="d-block d-md-none">
                        @foreach($anggotaKelompok as $anggota)
                        <div class="border-bottom py-3 {{ $loop->last ? 'border-0' : '' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="fw-medium text-dark mb-1">{{ $anggota->nama_anggota }}</p>
                                    <small class="text-muted">Anggota #{{ $loop->iteration }}</small>
                                </div>
                                <button onclick="hapusAnggota({{ $anggota->id_anggota_kelompok }}, '{{ $anggota->nama_anggota }}')" 
                                        class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Desktop View -->
                    <div class="d-none d-md-block">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="small text-uppercase fw-medium text-muted">No</th>
                                        <th scope="col" class="small text-uppercase fw-medium text-muted">Nama Anggota</th>
                                        <th scope="col" class="small text-uppercase fw-medium text-muted text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($anggotaKelompok as $anggota)
                                    <tr>
                                        <td class="align-middle">{{ $loop->iteration }}</td>
                                        <td class="align-middle fw-medium">{{ $anggota->nama_anggota }}</td>
                                        <td class="align-middle text-end">
                                            <button onclick="hapusAnggota({{ $anggota->id_anggota_kelompok }}, '{{ $anggota->nama_anggota }}')" 
                                                    class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-people-fill fs-1 text-muted mb-3"></i>
                        <p class="text-muted">Belum ada anggota kelompok</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Kelompok -->
<div class="modal fade" id="editKelompokModal" tabindex="-1" aria-labelledby="editKelompokModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editKelompokModalLabel">Edit Informasi Kelompok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peternak.kelompok.update') }}" method="POST" id="editKelompokForm">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <!-- Nama Kelompok (readonly) -->
                        <div class="col-12">
                            <label class="form-label fw-medium">Nama Kelompok</label>
                            <input type="text" class="form-control bg-light" value="{{ $kelompok->nama_kelompok }}" readonly>
                            <div class="form-text">Nama kelompok tidak dapat diubah</div>
                        </div>

                        <!-- Kecamatan -->
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium">Kecamatan <span class="text-danger">*</span></label>
                            <input type="text" name="kecamatan" class="form-control" value="{{ $kelompok->kecamatan }}" required>
                        </div>

                        <!-- Desa -->
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium">Desa <span class="text-danger">*</span></label>
                            <input type="text" name="desa" class="form-control" value="{{ $kelompok->desa }}" required>
                        </div>

                        <!-- Alamat -->
                        <div class="col-12">
                            <label class="form-label fw-medium">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" rows="3" class="form-control" required>{{ $kelompok->alamat }}</textarea>
                        </div>

                        <!-- SK Pembentukan -->
                        <div class="col-12">
                            <label class="form-label fw-medium">SK Pembentukan <span class="text-danger">*</span></label>
                            <input type="text" name="sk_pembentukan" class="form-control" value="{{ $kelompok->sk_pembentukan }}" required>
                        </div>

                        <!-- Tanggal Pembentukan -->
                        <div class="col-12">
                            <label class="form-label fw-medium">Tanggal Pembentukan <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_pembentukan" class="form-control" 
                                   value="{{ $kelompok->tgl_pembentukan ? $kelompok->tgl_pembentukan->format('Y-m-d') : '' }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Anggota -->
<div class="modal fade" id="tambahAnggotaModal" tabindex="-1" aria-labelledby="tambahAnggotaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahAnggotaModalLabel">Tambah Anggota Kelompok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peternak.anggota.store') }}" method="POST" id="tambahAnggotaForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Anggota <span class="text-danger">*</span></label>
                        <input type="text" name="nama_anggota" class="form-control" placeholder="Masukkan nama anggota" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah Anggota</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="hapusAnggotaModal" tabindex="-1" aria-labelledby="hapusAnggotaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-question-circle-fill fs-1 text-warning"></i>
                </div>
                <h5 class="modal-title mb-3">Hapus Anggota</h5>
                <p class="text-muted">Apakah Anda yakin ingin menghapus <span id="namaAnggotaHapus" class="fw-medium"></span> dari kelompok?</p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" onclick="konfirmasiHapusAnggota()" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-question-circle-fill fs-1 text-warning"></i>
                </div>
                <h5 class="modal-title mb-3">Konfirmasi Perubahan</h5>
                <p class="text-muted">Apakah Anda yakin ingin menyimpan perubahan ini?</p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" onclick="confirmAction()" class="btn btn-success">Ya, Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Success -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                </div>
                <h5 class="modal-title mb-3">Berhasil!</h5>
                <p class="text-muted" id="successMessage">Data berhasil disimpan.</p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" onclick="closeSuccessModal()" class="btn btn-success">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Error -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-x-circle-fill fs-1 text-danger"></i>
                </div>
                <h5 class="modal-title mb-3">Error!</h5>
                <p class="text-muted" id="errorMessage">Terjadi kesalahan saat menyimpan data.</p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" onclick="closeErrorModal()" class="btn btn-danger">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let idAnggotaHapus = null;

// Initialize Bootstrap modals
let editKelompokModal, tambahAnggotaModal, hapusAnggotaModal, confirmModal, successModal, errorModal;

document.addEventListener('DOMContentLoaded', function() {
    editKelompokModal = new bootstrap.Modal(document.getElementById('editKelompokModal'));
    tambahAnggotaModal = new bootstrap.Modal(document.getElementById('tambahAnggotaModal'));
    hapusAnggotaModal = new bootstrap.Modal(document.getElementById('hapusAnggotaModal'));
    confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    successModal = new bootstrap.Modal(document.getElementById('successModal'));
    errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
});

// Modal functions for edit kelompok
function openEditKelompokModal() {
    editKelompokModal.show();
}

function closeEditKelompokModal() {
    editKelompokModal.hide();
}

// Modal functions for tambah anggota
function openTambahAnggotaModal() {
    tambahAnggotaModal.show();
}

function closeTambahAnggotaModal() {
    tambahAnggotaModal.hide();
    document.querySelector('#tambahAnggotaForm input[name="nama_anggota"]').value = '';
}

// Modal functions for hapus anggota
function hapusAnggota(id, nama) {
    idAnggotaHapus = id;
    document.getElementById('namaAnggotaHapus').textContent = nama;
    hapusAnggotaModal.show();
}

function closeHapusAnggotaModal() {
    hapusAnggotaModal.hide();
    idAnggotaHapus = null;
}

function konfirmasiHapusAnggota() {
    if (idAnggotaHapus) {
        // Create form to delete member
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/peternak/anggota/${idAnggotaHapus}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
    closeHapusAnggotaModal();
}

function openSuccessModal(message = 'Data berhasil disimpan.') {
    if (document.getElementById('successMessage')) {
        document.getElementById('successMessage').textContent = message;
    }
    successModal.show();
}

function closeSuccessModal() {
    successModal.hide();
    location.reload();
}

function openErrorModal(message = 'Terjadi kesalahan saat menyimpan data.') {
    if (document.getElementById('errorMessage')) {
        document.getElementById('errorMessage').textContent = message;
    }
    errorModal.show();
}

function closeErrorModal() {
    errorModal.hide();
}

// Function untuk submit edit kelompok
function submitEditKelompok() {
    const form = document.getElementById('editKelompokForm');
    
    // Validasi basic
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        openErrorModal('Mohon lengkapi semua field yang diperlukan!');
        return;
    }
    
    // Buat FormData dari form
    const formData = new FormData(form);
    
    console.log('Submitting edit kelompok data:', {
        action: form.action,
        data: Object.fromEntries(formData)
    });
    
    // Submit dengan fetch
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Cek content type
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json();
        } else {
            // Jika bukan JSON, mungkin redirect response
            throw new Error('Response bukan JSON, kemungkinan terjadi redirect');
        }
    })
    .then(data => {
        console.log('Response data:', data);
        editKelompokModal.hide();
        
        if (data.success) {
            openSuccessModal(data.message || 'Informasi kelompok berhasil diperbarui.');
        } else {
            openErrorModal(data.message || 'Terjadi kesalahan saat menyimpan data.');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        editKelompokModal.hide();
        openErrorModal('Terjadi kesalahan: ' + error.message);
    });
}

// Function untuk submit tambah anggota langsung tanpa konfirmasi modal
function submitTambahAnggota() {
    const form = document.getElementById('tambahAnggotaForm');
    const namaAnggota = form.querySelector('input[name="nama_anggota"]').value.trim();
    
    if (namaAnggota === '') {
        openErrorModal('Nama anggota tidak boleh kosong!');
        return;
    }
    
    // Buat FormData dari form yang masih ada di DOM
    const formData = new FormData();
    formData.append('_token', form.querySelector('input[name="_token"]').value);
    formData.append('nama_anggota', namaAnggota);
    
    console.log('Submitting form data:', {
        action: form.action,
        nama_anggota: namaAnggota
    });
    
    // Submit dengan fetch
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Cek content type
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json();
        } else {
            // Jika bukan JSON, mungkin redirect response
            throw new Error('Response bukan JSON, kemungkinan terjadi redirect');
        }
    })
    .then(data => {
        console.log('Response data:', data);
        tambahAnggotaModal.hide();
        
        if (data.success) {
            openSuccessModal(data.message || 'Anggota berhasil ditambahkan.');
        } else {
            openErrorModal(data.message || 'Terjadi kesalahan saat menyimpan data.');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        tambahAnggotaModal.hide();
        openErrorModal('Terjadi kesalahan: ' + error.message);
    });
}

// Handle form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Handle edit kelompok form
    const editKelompokForm = document.getElementById('editKelompokForm');
    if (editKelompokForm) {
        editKelompokForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Edit kelompok form submitted, calling submitEditKelompok');
            submitEditKelompok();
        });
    }
    
    // Handle tambah anggota form
    const tambahAnggotaForm = document.getElementById('tambahAnggotaForm');
    if (tambahAnggotaForm) {
        tambahAnggotaForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submitted:  calling submitTambahAnggota');
            submitTambahAnggota();  
        });
    }
});

// Handle success/error messages from server
@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        openSuccessModal('{{ session('success') }}');
    });
@endif

@if(session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        openErrorModal('{{ session('error') }}');
    });
@endif
</script>
@endpush