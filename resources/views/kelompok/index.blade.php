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
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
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
                                @forelse($kelompoks as $kelompok)
                                <tr style="cursor: pointer;" onclick="window.location.href='{{ route('kelompok.show', $kelompok->id_kelompok) }}'">
                                    <td><strong>{{ $kelompok->nama_kelompok }}</strong></td>
                                    <td>{{ $kelompok->alamat }}</td>
                                    <td>{{ $kelompok->desa }}</td>
                                    <td>{{ $kelompok->kecamatan }}</td>
                                    <td>{{ $kelompok->sk_pembentukan }}</td>
                                    <td>{{ $kelompok->tgl_pembentukan->format('d/m/Y') }}</td>
                                    @if(auth()->user()->role === 'admin')
                                    <td>
                                        <button class="btn btn-danger btn-sm" onclick="event.stopPropagation(); confirmDelete({{ $kelompok->id_kelompok }}, '{{ $kelompok->nama_kelompok }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? '7' : '6' }}" class="text-center">Tidak ada data kelompok</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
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
</script>
@endif
@endsection