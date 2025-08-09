@extends('layouts.app')

@section('title', 'Profil Kelompok - ' . $kelompok->nama_kelompok)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Profil Kelompok: {{ $kelompok->nama_kelompok }}</h5>
                    @if(auth()->user()->role === 'admin')
                    <div>
                        <a href="{{ route('kelompok.edit', $kelompok->id_kelompok) }}" class="btn btn-warning btn-sm me-2 my-2">
                            <i class="bi bi-pencil-square"></i> Edit Informasi
                        </a>
                        <a href="{{ route('kelompok.create-tahun-anggaran', $kelompok->id_kelompok) }}" class="btn btn-success btn-sm my-2">
                            <i class="bi bi-plus-lg"></i> Tambah Tahun Anggaran
                        </a>
                    </div>
                    @endif
                </div>
                <div class="card-body">
                    <!-- Informasi Kelompok -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informasi Kelompok</h6>
                            <table class="table table-borderless table-sm">
                                <tr><td><strong>Nama Kelompok:</strong></td><td>{{ $kelompok->nama_kelompok }}</td></tr>
                                <tr><td><strong>Alamat:</strong></td><td>{{ $kelompok->alamat }}</td></tr>
                                <tr><td><strong>Desa:</strong></td><td>{{ $kelompok->desa }}</td></tr>
                                <tr><td><strong>Kecamatan:</strong></td><td>{{ $kelompok->kecamatan }}</td></tr>
                                <tr><td><strong>SK Pembentukan:</strong></td><td>{{ $kelompok->sk_pembentukan }}</td></tr>
                                <tr><td><strong>Tanggal Pembentukan:</strong></td><td>{{ $kelompok->tgl_pembentukan->format('d/m/Y') }}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Pengurus Kelompok</h6>
                            <div class="row">
                                @php
                                    $jabatanList = ['ketua', 'sekretaris', 'bendahara'];
                                @endphp

                                @foreach($jabatanList as $jabatan)
                                    @php
                                        $peternak = $kelompok->peternak->firstWhere('jabatan', $jabatan);
                                        $nama = ucfirst($jabatan);
                                        $fotoPath = $peternak?->foto_ktp;
                                        $modalId = 'fotoModal_' . $jabatan;
                                    @endphp

                                    <div class="col-12 mb-3">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    @if($peternak && $fotoPath)
                                                        <img src="{{ asset('storage/' . $fotoPath) }}" 
                                                            class="rounded me-3" width="60" height="60" 
                                                            style="object-fit: cover; cursor: pointer;"
                                                            data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                                                    @else
                                                        <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center"
                                                            style="width: 60px; height: 60px;">
                                                            <i class="bi bi-person text-white fs-4"></i>
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <h6 class="mb-1">{{ $peternak?->pengguna?->nama ?? 'Belum ditentukan' }}</h6>
                                                        <small class="text-muted">{{ $nama }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Reusable --}}
                                    @if($peternak && $fotoPath)
                                        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="{{ $modalId }}Label">Foto KTP {{ ucfirst($jabatan) }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <img src="{{ asset('storage/' . $fotoPath) }}" class="img-fluid rounded" alt="Foto KTP {{ ucfirst($jabatan) }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Anggota Kelompok -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary">Anggota Kelompok</h6>
                            @if($kelompok->anggotaKelompok->count() > 0)
                            <div class="row">
                                @foreach($kelompok->anggotaKelompok as $anggota)
                                <div class="col-md-4 col-sm-6 mb-2">
                                    <div class="bg-light p-2 rounded mt-2">
                                        <i class="bi bi-people-fill me-2"></i>{{ $anggota->nama_anggota }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-muted">Belum ada anggota kelompok</p>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Bantuan -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary">Tahun Anggaran</h6>
                            @if($tahunAnggarans->count() > 0)
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <select class="form-select mt-2" id="tahunAnggaranSelect">
                                        @foreach($tahunAnggarans as $tahun)
                                        <option value="{{ $tahun }}" {{ $tahun == $selectedYear ? 'selected' : '' }}>{{ $tahun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary mt-2" onclick="loadDetailBantuan()">Tampilkan</button>
                                </div>
                            </div>
                            
                            <div id="detailBantuanContainer">
                                @if($detailBantuan)
                                @include('kelompok.partials.detail-bantuan', ['detail' => $detailBantuan])
                                @endif
                            </div>
                            @else
                            <p class="text-muted">Belum ada data bantuan</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadDetailBantuan() {
    const tahun = document.getElementById('tahunAnggaranSelect').value;
    
    fetch(`{{ route('kelompok.detail-bantuan', $kelompok->id_kelompok) }}?tahun_anggaran=${tahun}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                updateDetailBantuan(data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function updateDetailBantuan(detail) {
    function ucwords(str) {
    return str
        .replace(/_/g, ' ') // ganti underscore jadi spasi
        .toLowerCase()
        .replace(/\b\w/g, char => char.toUpperCase()); // kapital setiap kata
    }

    let html = `
        <div class="table-responsive">
            <table class="table table-bordered">
                <colgroup>
                    <col style="width: 30%;">
                    <col style="width: 70%;">
                </colgroup>
                <tr><td><strong>Sumber Dana:</strong></td><td>${detail.sumber_dana}</td></tr>
                <tr><td><strong>Nomor Proposal:</strong></td><td>${detail.nomor_proposal}</td></tr>
                <tr><td><strong>Tanggal Proposal:</strong></td><td>${new Date(detail.tgl_proposal).toLocaleDateString('id-ID')}</td></tr>
                <tr><td><strong>NPHD:</strong></td><td>${detail.nphd}</td></tr>
                <tr><td><strong>Nomor NPHD:</strong></td><td>${detail.nomor_nphd}</td></tr>
                <tr><td><strong>Nomor BA Serah Terima:</strong></td><td>${detail.nomor_ba_serah_terima}</td></tr>
                <tr><td><strong>Tanggal BA Serah Terima:</strong></td><td>${new Date(detail.tgl_ba_serah_terima).toLocaleDateString('id-ID')}</td></tr>
                <tr><td><strong>Jenis Ternak:</strong></td><td>${ucwords(detail.jenis_ternak)}</td></tr>`;
    
    if (detail.jenis_ternak === 'unggas_petelur') {
        html += `<tr><td><strong>Populasi Awal:</strong></td><td>${detail.populasi_awal_betina} ekor</td></tr>`;
    } else {
        html += `
            <tr><td><strong>Populasi Awal Jantan:</strong></td><td>${detail.populasi_awal_jantan} ekor</td></tr>
            <tr><td><strong>Populasi Awal Betina:</strong></td><td>${detail.populasi_awal_betina} ekor</td></tr>
            <tr><td><strong>Total Populasi Awal:</strong></td><td>${detail.total_populasi_awal} ekor</td></tr>`;
    }
    
    html += `</table></div>`;
    
    document.getElementById('detailBantuanContainer').innerHTML = html;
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
@endsection