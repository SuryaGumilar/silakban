@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="min-vh-100 bg-light">
    <div class="container py-4">
        <!-- Header -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="me-3 flex-shrink-0">
                                @if($peternak->pengguna->foto)
                                    <img src="{{ asset('storage/' . $peternak->pengguna->foto) }}" 
                                         alt="Foto Profil" 
                                         class="rounded-circle object-fit-cover" 
                                         style="width: 80px; height: 80px;">
                                @else
                                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" 
                                         style="width: 80px; height: 80px;">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h1 class="h3 fw-bold text-dark mb-1">{{ $peternak->pengguna->nama }}</h1>
                                <p class="text-muted mb-1">{{ ucfirst($peternak->jabatan) }} - {{ $peternak->kelompok->nama_kelompok }}</p>
                                <small class="text-muted">ID: {{ $peternak->pengguna->username }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-3 mt-md-0">
                        <div class="d-grid d-md-block">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editProfilModal">
                                <i class="fas fa-edit me-2"></i>Edit Profil
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Informasi Pribadi -->
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-dark mb-3">Informasi Pribadi</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label text-muted small fw-medium">Nama Lengkap</label>
                                <p class="fw-medium text-dark mb-0">{{ $peternak->pengguna->nama }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-medium">Tanggal Lahir</label>
                                <p class="fw-medium text-dark mb-0">
                                    {{ $peternak->pengguna->tgl_lahir ? $peternak->pengguna->tgl_lahir->format('d F Y') : '-' }}
                                </p>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-medium">Username</label>
                                <p class="fw-medium text-dark mb-0">{{ $peternak->pengguna->username }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-medium">Jabatan</label>
                                <p class="fw-medium text-dark mb-0">{{ ucfirst($peternak->jabatan) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Foto KTP -->
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-dark mb-3">Foto KTP</h5>
                        @if($peternak->foto_ktp)
                            <div class="border rounded overflow-hidden">
                                <img src="{{ asset('storage/' . $peternak->foto_ktp) }}" 
                                     alt="Foto KTP" 
                                     class="img-fluid object-fit-cover" 
                                     style="height: 200px; width: 100%;">
                            </div>
                        @else
                            <div class="border border-2 border-dashed rounded p-4 text-center text-muted">
                                <i class="fas fa-id-card fa-3x mb-3 text-muted"></i>
                                <p class="mb-0">Foto KTP belum diunggah</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Ubah Password -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title text-dark mb-0">Keamanan Akun</h5>
                    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#passwordModal">
                        Ubah Password
                    </button>
                </div>
                <p class="text-muted mb-0">Terakhir diperbarui: {{ $peternak->pengguna->updated_at->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->
<div class="modal fade" id="editProfilModal" tabindex="-1" aria-labelledby="editProfilModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfilModalLabel">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peternak.profil.update') }}" method="POST" enctype="multipart/form-data" id="editProfilForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Nama -->
                        <div class="col-12">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   value="{{ $peternak->pengguna->nama }}" required>
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="col-12">
                            <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" 
                                   value="{{ $peternak->pengguna->tgl_lahir ? $peternak->pengguna->tgl_lahir->format('Y-m-d') : '' }}">
                        </div>

                        <!-- Foto Profil -->
                        <div class="col-12">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <div class="form-text">Format: JPG, PNG. Maksimal 2MB</div>
                        </div>

                        <!-- Foto KTP -->
                        <div class="col-12">
                            <label for="foto_ktp" class="form-label">Foto KTP</label>
                            <input type="file" class="form-control" id="foto_ktp" name="foto_ktp" accept="image/*">
                            <div class="form-text">Format: JPG, PNG. Maksimal 2MB</div>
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

<!-- Modal Ubah Password -->
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passwordModalLabel">Ubah Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peternak.password.update') }}" method="POST" id="passwordForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Lama <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label for="newPassword" class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="newPassword" name="password" required>
                        <div class="form-text">Minimal 8 karakter</div>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Perubahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                </div>
                <p class="mb-0">Apakah Anda yakin ingin menyimpan perubahan ini?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="confirmAction()">Ya, Simpan</button>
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
                    <i class="fas fa-check-circle fa-3x text-success"></i>
                </div>
                <h5 class="mb-3">Berhasil!</h5>
                <p class="mb-3" id="successMessage">Profil berhasil diperbarui.</p>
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
                    <i class="fas fa-times-circle fa-3x text-danger"></i>
                </div>
                <h5 class="mb-3">Error!</h5>
                <p class="mb-3" id="errorMessage">Terjadi kesalahan saat menyimpan data.</p>
                <button type="button" class="btn btn-danger" onclick="closeErrorModal()">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentForm = null;

function openConfirmModal() {
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    confirmModal.show();
}

function closeConfirmModal() {
    const confirmModal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
    if (confirmModal) {
        confirmModal.hide();
    }
    currentForm = null;
}

function openSuccessModal(message = 'Berhasil menyimpan perubahan.') {
    document.getElementById('successMessage').textContent = message;
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
}

function closeSuccessModal() {
    const successModal = bootstrap.Modal.getInstance(document.getElementById('successModal'));
    if (successModal) {
        successModal.hide();
    }
    setTimeout(() => {
        location.reload();
    }, 300);
}

function openErrorModal(message = 'Terjadi kesalahan saat menyimpan data.') {
    document.getElementById('errorMessage').textContent = message;
    const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
    errorModal.show();
}

function closeErrorModal() {
    const errorModal = bootstrap.Modal.getInstance(document.getElementById('errorModal'));
    if (errorModal) {
        errorModal.hide();
    }
}

function confirmAction() {
    if (currentForm) {
        // Close confirmation modal first
        closeConfirmModal();
        
        // Submit form after modal is closed
        setTimeout(() => {
            currentForm.submit();
        }, 300);
    }
}

// Handle form submissions
document.getElementById('editProfilForm').addEventListener('submit', function(e) {
    e.preventDefault();
    currentForm = this;
    
    // Close edit modal first
    const editModal = bootstrap.Modal.getInstance(document.getElementById('editProfilModal'));
    if (editModal) {
        editModal.hide();
    }
    
    // Show confirmation modal after edit modal is closed
    setTimeout(() => {
        openConfirmModal();
    }, 300);
});

document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    if (newPassword !== confirmPassword) {
        // Close password modal first
        const passwordModal = bootstrap.Modal.getInstance(document.getElementById('passwordModal'));
        if (passwordModal) {
            passwordModal.hide();
        }
        
        setTimeout(() => {
            openErrorModal('Password konfirmasi tidak cocok!');
        }, 300);
        return;
    }
    
    if (newPassword.length < 8) {
        // Close password modal first
        const passwordModal = bootstrap.Modal.getInstance(document.getElementById('passwordModal'));
        if (passwordModal) {
            passwordModal.hide();
        }
        
        setTimeout(() => {
            openErrorModal('Password minimal 8 karakter!');
        }, 300);
        return;
    }
    
    currentForm = this;
    
    // Close password modal first
    const passwordModal = bootstrap.Modal.getInstance(document.getElementById('passwordModal'));
    if (passwordModal) {
        passwordModal.hide();
    }
    
    // Show confirmation modal after password modal is closed
    setTimeout(() => {
        openConfirmModal();
    }, 300);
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