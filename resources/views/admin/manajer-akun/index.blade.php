@extends('layouts.app')

@section('title', 'Manajer Akun')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-people-fill me-2"></i>Manajer Akun
                    </h4>
                </div>
                
                <div class="card-body">
                    <!-- Form Pencarian -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <form method="GET" action="{{ route('admin.manajer-akun.index') }}" class="d-flex gap-2">
                                <div class="flex-grow-1">
                                    <input type="text" 
                                           name="search" 
                                           class="form-control" 
                                           placeholder="Cari berdasarkan nama, username, role, nama kelompok, atau jabatan..."
                                           value="{{ request('search') }}">
                                </div>
                                <button type="submit" class="btn btn-primary w-20">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('admin.manajer-akun.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-lg"></i> Reset
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Akun -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-light">
                                <tr class="align-middle">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Nama Kelompok</th>
                                    <th>Jabatan</th>
                                    <th width="100">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengguna as $index => $user)
                                    <tr>
                                        <td>{{ $pengguna->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($user->foto)
                                                    <img src="{{ asset('storage/' . $user->foto) }}" 
                                                         alt="Foto" 
                                                         class="rounded-circle me-2" 
                                                         width="40" 
                                                         height="40"
                                                         style="object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px; aspect-ratio: 1;">
                                                         <i class="bi bi-person text-white"></i>
                                                    </div>
                                                @endif
                                                <strong>{{ $user->nama }}</strong>
                                            </div>
                                        </td>
                                        <td>{{ $user->tgl_lahir ? $user->tgl_lahir->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            <code>{{ $user->username }}</code>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'petugas' ? 'warning' : 'success') }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($user->peternak && $user->peternak->kelompok)
                                                {{ $user->peternak->kelompok->nama_kelompok }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->peternak)
                                                <span class="badge bg-info">
                                                    {{ ucfirst($user->peternak->jabatan) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete({{ $user->id_pengguna }}, '{{ $user->nama }}')">
                                                    <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox-fill fs-1 mb-3"></i>
                                                <p>Tidak ada data akun yang ditemukan</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($pengguna->hasPages())
                        <div class="card-footer bg-light border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    Menampilkan {{ $pengguna->firstItem() }} - {{ $pengguna->lastItem() }} 
                                    dari {{ $pengguna->total() }} akun
                                </div>
                                <div class="mt-3">
                                    {{ $pengguna->withQueryString()->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Tombol Buat Akun -->
                    <div class="text-center mt-4 pt-4 border-top">
                        <a href="{{ route('admin.manajer-akun.create') }}" class="btn btn-success btn-lg">
                            <i class="bi bi-plus-lg me-2"></i>Buat Akun Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle fs-1"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus akun <strong id="deleteName"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="bi bi-trash-fill"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let deleteId = null;

function confirmDelete(id, name) {
    deleteId = id;
    document.getElementById('deleteName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteId) {
        fetch(`/admin/manajer-akun/${deleteId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Tutup modal
                bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                
                // Tampilkan notifikasi sukses
                showNotification('success', data.message);
                
                // Reload halaman setelah delay singkat
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Terjadi kesalahan saat menghapus akun');
        });
    }
});

function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        <i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        showNotification('success', '{{ session("success") }}');
    });
@endif

@if(session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        showNotification('error', '{{ session("error") }}');
    });
@endif

</script>
@endpush

@push('styles')
<style>
.table th {
    font-weight: 600;
    font-size: 0.9rem;
}

.table td {
    vertical-align: middle;
    font-size: 0.9rem;
}

.badge {
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.4rem;
        font-size: 0.7rem;
    }
}

.card {
    border-radius: 12px;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
    border-bottom: none;
}

.btn {
    border-radius: 8px;
}

.form-control {
    border-radius: 8px;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}
</style>
@endpush