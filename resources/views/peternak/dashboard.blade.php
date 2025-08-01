@extends('layouts.app')

@section('title', 'Dashboard - ' . $kelompok->nama_kelompok)

@section('content')
<div class="min-vh-100" style="background-color: #f8f9fa;">
    <!-- Header Info Kelompok -->
    <div class="text-white" style="background: linear-gradient(45deg, #059669, #047857);">
        <div class="container-fluid px-4 py-4">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-3">
                        <!-- Ikon Hewan Dinamis -->
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" 
                             style="width: 56px; height: 56px; background-color: rgba(255,255,255,0.2);">
                            @switch($detailBantuan->jenis_ternak)
                                @case('sapi')
                                    <i class="bi bi-circle-fill text-white" style="font-size: 2rem;"></i>
                                    @break
                                @case('sapi_perah')
                                    <i class="bi bi-droplet-fill text-white" style="font-size: 2rem;"></i>
                                    @break
                                @case('kerbau')
                                    <i class="bi bi-circle-square text-white" style="font-size: 2rem;"></i>
                                    @break
                                @case('domba')
                                    <i class="bi bi-cloud-fill text-white" style="font-size: 2rem;"></i>
                                    @break
                                @case('kambing')
                                    <i class="bi bi-triangle-fill text-white" style="font-size: 2rem;"></i>
                                    @break
                                @case('unggas_petelur')
                                    <i class="bi bi-egg-fill text-white" style="font-size: 2rem;"></i>
                                    @break
                            @endswitch
                        </div>
                        
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $kelompok->nama_kelompok }}</h1>
                            <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                                {{ ucfirst(str_replace('_', ' ', $detailBantuan->jenis_ternak)) }} • {{ $detailBantuan->tahun_anggaran }}
                            </p>
                        </div>
                    </div>
                    <div class="small" style="color: rgba(255,255,255,0.8);">
                        <p class="d-flex align-items-center mb-0">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            {{ $kelompok->alamat }}, {{ $kelompok->desa }}, {{ $kelompok->kecamatan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 py-4">
        <!-- Peringatan Wajib Laporan -->
        @if($showWarning)
        <div class="mb-4">
            <div class="alert alert-warning border-start border-warning border-4 d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Peringatan:</strong> Wajib melaporkan data populasi ternak pada tanggal 1-3 bulan ini.
                </div>
            </div>
        </div>
        @endif

        <!-- Stats Cards Grid -->
        <div class="row g-3 g-md-4 mb-4">
            <!-- Card Populasi Jantan -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="flex-grow-1">
                                <p class="text-muted small fw-medium mb-2">Populasi Jantan</p>
                                <h3 class="fw-bold text-primary mb-0">
                                    {{ number_format($detailBantuan->populasi_akhir_jantan) }}
                                </h3>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                 style="width: 48px; height: 48px; background-color: rgba(13, 110, 253, 0.1);">
                                <i class="bi bi-person-fill text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Populasi Betina -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="flex-grow-1">
                                <p class="text-muted small fw-medium mb-2">Populasi Betina</p>
                                <h3 class="fw-bold mb-0" style="color: #d63384;">
                                    {{ number_format($detailBantuan->populasi_akhir_betina) }}
                                </h3>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                 style="width: 48px; height: 48px; background-color: rgba(214, 51, 132, 0.1);">
                                <i class="bi bi-person-fill" style="color: #d63384;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Total Populasi -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="flex-grow-1">
                                <p class="text-muted small fw-medium mb-2">Total Populasi</p>
                                <h3 class="fw-bold text-success mb-0">
                                    {{ number_format($detailBantuan->total_populasi_akhir) }}
                                </h3>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                 style="width: 48px; height: 48px; background-color: rgba(25, 135, 84, 0.1);">
                                <i class="bi bi-check-circle-fill text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Tombol Buat Laporan -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center">
                        <a href="{{ route('peternak.laporan.create') }}" class="btn w-100 text-white fw-medium py-3" style="background: linear-gradient(45deg, #059669, #047857);">
                            <i class="bi bi-plus-circle me-2"></i>
                            Buat Laporan Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Laporan Terakhir -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0 fw-semibold">Laporan Terakhir</h5>
            </div>
            
            @if($laporanTerakhir->count() > 0)
                <!-- Mobile View -->
                <div class="d-block d-md-none">
                    @foreach($laporanTerakhir as $laporan)
                    <div class="card-body border-bottom">
                        <div class="row g-3">
                            <div class="col-8">
                                <h6 class="fw-medium mb-1">{{ $laporan->tgl_laporan->format('d/m/Y') }}</h6>
                                <small class="text-muted">Kejadian: {{ $laporan->tgl_kejadian->format('d/m/Y') }}</small>
                            </div>
                            <div class="col-4 text-end">
                                <span class="badge 
                                    @if($laporan->jenis_laporan == 'lahir') bg-success
                                    @elseif($laporan->jenis_laporan == 'mati') bg-danger
                                    @elseif($laporan->jenis_laporan == 'dijual') bg-primary
                                    @else bg-warning @endif">
                                    {{ ucfirst($laporan->jenis_laporan) }}
                                </span>
                            </div>
                            <div class="col-6">
                                <small class="fw-medium
                                    @if($laporan->jenis_laporan == 'lahir') text-success
                                    @else text-danger @endif">
                                    @if($laporan->jenis_laporan == 'lahir')
                                        <i class="bi bi-arrow-up"></i> +{{ $laporan->jantan }}/{{ $laporan->betina }}
                                    @else
                                        <i class="bi bi-arrow-down"></i> -{{ $laporan->jantan }}/{{ $laporan->betina }}
                                    @endif
                                </small>
                            </div>
                            <div class="col-6 text-end">
                                <div class="small">
                                    <div class="fw-medium">Total: {{ number_format($laporan->populasi_akhir_total) }}</div>
                                    <div class="text-muted">J:{{ $laporan->populasi_akhir_jantan }} B:{{ $laporan->populasi_akhir_betina }}</div>
                                </div>
                            </div>
                            @if($laporan->keterangan)
                            <div class="col-12">
                                <small class="text-muted">{{ $laporan->keterangan }}</small>
                            </div>
                            @endif
                            <div class="col-12">
                                <small class="text-muted">
                                    @if($laporan->validator)
                                        Divalidasi: {{ $laporan->validator->nama }} ({{ $laporan->validator->id_pengguna }})
                                    @else
                                        <span class="text-warning">Belum divalidasi</span>
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Desktop View -->
                <div class="d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="fw-medium">Tanggal Laporan</th>
                                    <th class="fw-medium">Tanggal Kejadian</th>
                                    <th class="fw-medium">Jenis Laporan</th>
                                    <th class="fw-medium">Perubahan (J/B)</th>
                                    <th class="fw-medium">Populasi Akhir</th>
                                    <th class="fw-medium">Keterangan</th>
                                    <th class="fw-medium">Divalidasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanTerakhir as $laporan)
                                <tr>
                                    <td>{{ $laporan->tgl_laporan->format('d/m/Y') }}</td>
                                    <td class="text-muted">{{ $laporan->tgl_kejadian->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($laporan->jenis_laporan == 'lahir') bg-success
                                            @elseif($laporan->jenis_laporan == 'mati') bg-danger
                                            @elseif($laporan->jenis_laporan == 'dijual') bg-primary
                                            @else bg-warning @endif">
                                            {{ ucfirst($laporan->jenis_laporan) }}
                                        </span>
                                    </td>
                                    <td class="fw-medium
                                        @if($laporan->jenis_laporan == 'lahir') text-success
                                        @else text-danger @endif">
                                        @if($laporan->jenis_laporan == 'lahir')
                                            <i class="bi bi-arrow-up"></i> +{{ $laporan->jantan }}/{{ $laporan->betina }}
                                        @else
                                            <i class="bi bi-arrow-down"></i> -{{ $laporan->jantan }}/{{ $laporan->betina }}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ number_format($laporan->populasi_akhir_total) }}</div>
                                        <small class="text-muted">J: {{ $laporan->populasi_akhir_jantan }}, B: {{ $laporan->populasi_akhir_betina }}</small>
                                    </td>
                                    <td class="text-muted" style="max-width: 200px;">
                                        <div class="text-truncate">{{ $laporan->keterangan ?: '-' }}</div>
                                    </td>
                                    <td class="text-muted">
                                        @if($laporan->validator)
                                            <div class="fw-medium text-dark">{{ $laporan->validator->nama }}</div>
                                            <small>ID: {{ $laporan->validator->id_pengguna }}</small>
                                        @else
                                            <span class="text-warning">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                @if($laporanTerakhir->hasPages())
                <div class="card-footer bg-light">
                    {{ $laporanTerakhir->links() }}
                </div>
                @endif
            @else
                <div class="card-body text-center py-5">
                    <i class="bi bi-file-text text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 fw-medium">Belum ada laporan</h5>
                    <p class="text-muted">Mulai dengan membuat laporan pertama Anda</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection