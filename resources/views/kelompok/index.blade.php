@extends('layouts.app')

@section('title', 'Kelompok Peternak')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Kelompok Peternak</h5>
                </div>
                <div class="card-body">
                    <!-- Form Pencarian -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <form method="GET" action="{{ route('kelompok.index') }}" class="row g-2">
                                <div class="col-md-10">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Cari berdasarkan nama kelompok, alamat, desa, atau kecamatan..." 
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-search"></i> Cari
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Kelompok</th>
                                    <th>Alamat</th>
                                    <th>Desa</th>
                                    <th>Kecamatan</th>
                                    <th>SK Pembentukan</th>
                                    <th>Tanggal Pembentukan</th>
                                    @if(auth()->user()->role === 'admin')
                                    <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelompoks as $index => $kelompok)
                                <tr style="cursor: pointer;" onclick="window.location.href='{{ route('kelompok.show', $kelompok->id_kelompok) }}'">
                                    <td>{{ ($kelompoks->currentPage() - 1) * $kelompoks->perPage() + $index + 1 }}</td>
                                    <td><strong>{{ $kelompok->nama_kelompok }}</strong></td>
                                    <td>{{ $kelompok->alamat }}</td>
                                    <td>{{ $kelompok->desa }}</td>
                                    <td>{{ $kelompok->kecamatan }}</td>
                                    <td>{{ $kelompok->sk_pembentukan }}</td>
                                    <td>{{ $kelompok->tgl_pembentukan->format('d/m/Y') }}</td>
                                    @if(auth()->user()->role === 'admin')
                                    <td class="pe-4">
                                        <button class="btn btn-danger btn-sm" onclick="event.stopPropagation(); confirmDelete({{ $kelompok->id_kelompok }}, '{{ $kelompok->nama_kelompok }}')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? '8' : '7' }}" class="text-center">Tidak ada data kelompok</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Menampilkan {{ $kelompoks->firstItem() ?? 0 }} hingga {{ $kelompoks->lastItem() ?? 0 }} 
                            dari {{ $kelompoks->total() }} data
                        </div>
                        <div>
                            {{ $kelompoks->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kelompok <strong id="kelompokName"></strong>?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('kelompokName').textContent = name;
    document.getElementById('deleteForm').action = `/kelompok/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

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
@endif
@endsection