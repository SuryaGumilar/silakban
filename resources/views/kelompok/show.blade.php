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
                        <a href="{{ route('kelompok.edit', $kelompok->id_kelompok) }}" class="btn btn-warning btn-sm me-2">
                            <i class="fas fa-edit"></i> Edit Informasi
                        </a>
                        <a href="{{ route('kelompok.create-tahun-anggaran', $kelompok->id_kelompok) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Tambah Tahun Anggaran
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
                                @if($kelompok->ketua)
                                <div class="col-12 mb-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                @if($kelompok->ketua->foto_ktp)
                                                <img src="{{ asset('storage/' . $kelompok->ketua->foto_ktp) }}" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                                @else
                                                <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-1">{{ $kelompok->ketua->pengguna->nama }}</h6>
                                                    <small class="text-muted">Ketua</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($kelompok->sekretaris)
                                <div class="col-12 mb-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                @if($kelompok->sekretaris->foto_ktp)
                                                <img src="{{ asset('storage/' . $kelompok->sekretaris->foto_ktp) }}" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                                @else
                                                <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-1">{{ $kelompok->sekretaris->pengguna->nama }}</h6>
                                                    <small class="text-muted">Sekretaris</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($kelompok->bendahara)
                                <div class="col-12 mb-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                @if($kelompok->bendahara->foto_ktp)
                                                <img src="{{ asset('storage/' . $kelompok->bendahara->foto_ktp) }}" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                                @else
                                                <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-1">{{ $kelompok->bendahara->pengguna->nama }}</h6>
                                                    <small class="text-muted">Bendahara</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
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
                                    <div class="bg-light p-2 rounded">
                                        <i class="fas fa-user-friends me-2"></i>{{ $anggota->nama_anggota }}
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
                            <h6 class="text-primary">Detail Bantuan</h6>
                            @if($tahunAnggarans->count() > 0)
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <select class="form-select" id="tahunAnggaranSelect">
                                        @foreach($tahunAnggarans as $tahun)
                                        <option value="{{ $tahun }}" {{ $tahun == $selectedYear ? 'selected' : '' }}>{{ $tahun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary" onclick="loadDetailBantuan()">Tampilkan</button>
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
    let html = `
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr><td><strong>Sumber Dana:</strong></td><td>${detail.sumber_dana}</td></tr>
                <tr><td><strong>Nomor Proposal:</strong></td><td>${detail.nomor_proposal}</td></tr>
                <tr><td><strong>Tanggal Proposal:</strong></td><td>${new Date(detail.tgl_proposal).toLocaleDateString('id-ID')}</td></tr>
                <tr><td><strong>NPHD:</strong></td><td>${detail.nphd}</td></tr>
                <tr><td><strong>Nomor NPHD:</strong></td><td>${detail.nomor_nphd}</td></tr>
                <tr><td><strong>Nomor BA Serah Terima:</strong></td><td>${detail.nomor_ba_serah_terima}</td></tr>
                <tr><td><strong>Tanggal BA Serah Terima:</strong></td><td>${new Date(detail.tgl_ba_serah_terima).toLocaleDateString('id-ID')}</td></tr>
                <tr><td><strong>Jenis Ternak:</strong></td><td>${detail.jenis_ternak.replace('_', ' ').toUpperCase()}</td></tr>`;
    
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
</script>
@endsection