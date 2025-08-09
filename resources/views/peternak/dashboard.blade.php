@extends('layouts.app')

@section('title', 'Dashboard - ' . $kelompok->nama_kelompok)

@section('content')
<div class="min-vh-100" style="background-color: #f8f9fa;">
    <!-- Header Info Kelompok -->
    <div class="container-fluid px-4 pt-4 pb-0">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-white p-4" style="background: linear-gradient(135deg, #2c5aa0, #1e3d72); border-radius: 0.5rem;">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="d-flex align-items-center mb-3">
                            <!-- Ikon Hewan Dinamis -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" 
                                style="width: 56px; height: 56px; background-color: rgba(255,255,255,0.2);">
                                @switch($detailBantuan->jenis_ternak)
                                    @case('sapi')
                                        <span style="font-size: 2rem;">🐮</span>
                                        @break
                                    @case('sapi_perah')
                                        <span style="font-size: 2rem;">🐄</span>
                                        @break
                                    @case('kerbau')
                                        <span style="font-size: 2rem;">🐃</span>
                                        @break
                                    @case('domba')
                                        <span style="font-size: 2rem;">🐏</span>
                                        @break
                                    @case('kambing')
                                        <span style="font-size: 2rem;">🐐</span>
                                        @break
                                    @case('unggas_petelur')
                                        <span style="font-size: 2rem;">🥚</span>
                                        @break
                                @endswitch
                            </div>
                            
                            <div>
                                <h1 class="h3 fw-bold mb-1">{{ $kelompok->nama_kelompok }}</h1>
                                <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                                    {{ ucfirst(str_replace('_', ' ', $detailBantuan->jenis_ternak)) }} • Tahun Anggaran {{ $detailBantuan->tahun_anggaran }}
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
            @if ($isUnggas)
                <!-- Card Total Produksi Telur -->
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="flex-grow-1">
                                    <p class="text-muted small fw-medium mb-2">Total Produksi Telur</p>
                                    <h3 class="fw-bold text-primary mb-0">
                                        {{ number_format($populasiJantan) }} {{-- diasumsikan ini menyimpan jumlah telur --}}
                                    </h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                    style="width: 48px; height: 48px; background-color: rgba(13, 110, 253, 0.1);">
                                    <i class="bi bi-egg-fill text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Populasi Betina (menjadi Populasi ekor) -->
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="flex-grow-1">
                                    <p class="text-muted small fw-medium mb-2">Populasi (ekor)</p>
                                    <h3 class="fw-bold mb-0" style="color: #d63384;">
                                        {{ number_format($populasiBetina) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                    style="width: 48px; height: 48px; background-color: rgba(214, 51, 132, 0.1);">
                                    <i class="bi bi-gender-female" style="color: #d63384;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Tombol Buat Laporan -->
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 d-flex align-items-center">
                            <a href="{{ route('peternak.laporan.create') }}" 
                               class="btn w-100 text-white fw-medium py-3 btn-create-report" 
                               style="background: linear-gradient(45deg, #059669, #047857); 
                                      border: none; 
                                      transition: all 0.3s ease;
                                      box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
                                      position: relative;
                                      overflow: hidden;">
                                <i class="bi bi-plus-circle me-2"></i>
                                Buat Laporan Baru
                            </a>
                        </div>
                    </div>
                </div>

            @else
                <!-- Card Populasi Jantan -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="flex-grow-1">
                                    <p class="text-muted small fw-medium mb-2">Populasi Jantan</p>
                                    <h3 class="fw-bold text-primary mb-0">
                                        {{ number_format($populasiJantan) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                    style="width: 48px; height: 48px; background-color: rgba(13, 110, 253, 0.1);">
                                    <i class="bi bi-gender-male text-primary"></i>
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
                                        {{ number_format($populasiBetina) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center ms-3" 
                                    style="width: 48px; height: 48px; background-color: rgba(214, 51, 132, 0.1);">
                                    <i class="bi bi-gender-female" style="color: #d63384;"></i>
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
                                    <p class="text-muted small fw-medium mb-2">Total<br>Populasi</p>
                                    <h3 class="fw-bold text-success mb-0">
                                        {{ number_format($totalPopulasi) }}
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
                            <a href="{{ route('peternak.laporan.create') }}" 
                               class="btn w-100 text-white fw-medium py-3 btn-create-report" 
                               style="background: linear-gradient(45deg, #059669, #047857); 
                                      border: none; 
                                      transition: all 0.3s ease;
                                      box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
                                      position: relative;
                                      overflow: hidden;">
                                <i class="bi bi-plus-circle me-2"></i>
                                Buat Laporan Baru
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Tabel Laporan Terakhir -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0 fw-semibold">Laporan Terakhir</h5>
                <small class="text-muted">Klik pada baris untuk melihat detail laporan</small>
            </div>
            
            @if($laporanTerbaru->count() > 0)
                <!-- Mobile View -->
                <div class="d-block d-md-none">
                    @foreach($laporanTerbaru as $laporan)
                    <div class="card-body border-bottom py-3 px-3 cursor-pointer hover-bg-light" 
                         onclick="window.location.href='{{ route('peternak.laporan.show', $laporan) }}'" 
                         style="cursor: pointer;">
                        <div class="row g-2">
                            <div class="col-8">
                                <h6 class="fw-semibold mb-1">{{ $laporan->tgl_laporan->format('d/m/Y') }}</h6>
                                <small class="text-muted">Kejadian: {{ $laporan->tgl_kejadian->format('d/m/Y') }}</small>
                            </div>
                            <div class="col-4 text-end">
                                <span class="badge 
                                    @if($laporan->jenis_laporan == 'lahir') bg-success
                                    @elseif($laporan->jenis_laporan == 'mati') bg-danger
                                    @elseif($laporan->jenis_laporan == 'dijual') bg-info text-dark
                                    @else bg-warning text-dark @endif text-capitalize">
                                    @if($isUnggas && $laporan->jenis_laporan == 'lahir')
                                        Produksi Telur
                                    @else
                                        {{ ucfirst($laporan->jenis_laporan) }}
                                    @endif
                                </span>
                            </div>
        
                            <div class="col-6">
                                <small class="fw-medium
                                    @if($laporan->jenis_laporan == 'lahir') text-success
                                    @else text-danger @endif">
                                    @if($isUnggas)
                                        @if($laporan->jenis_laporan == 'lahir')
                                            <i class="bi bi-arrow-up"></i> +{{ $laporan->jantan }} Butir
                                        @else
                                            <i class="bi bi-arrow-down"></i> -{{ $laporan->betina }} Ekor
                                        @endif
                                    @else
                                        @if($laporan->jenis_laporan == 'lahir')
                                            <i class="bi bi-arrow-up"></i>(J/B) +{{ $laporan->jantan }}/{{ $laporan->betina }}
                                        @else
                                            <i class="bi bi-arrow-down"></i>(J/B) -{{ $laporan->jantan }}/{{ $laporan->betina }}
                                        @endif
                                    @endif
                                </small>
                            </div>
        
                            <div class="col-6 text-end">
                                @if($isUnggas)
                                    <div class="small fw-medium">Populasi Saat Ini: {{ number_format($laporan->populasi_akhir_betina) }} ekor</div>
                                @else
                                    <div class="small fw-medium">Populasi Saat Ini: {{ number_format($laporan->total_populasi_akhir) }}</div>
                                    <div class="text-muted small">J:{{ $laporan->populasi_akhir_jantan }} B:{{ $laporan->populasi_akhir_betina }}</div>
                                @endif
                            </div>
        
                            @if($isUnggas)
                            <div class="col-12">
                                <div class="text-muted small">Total Produksi Telur: {{ number_format($laporan->populasi_akhir_jantan) }} butir</div>
                            </div>
                            @endif
        
                            @if($laporan->keterangan)
                            <div class="col-12">
                                <small class="text-muted">{{ $laporan->keterangan }}</small>
                            </div>
                            @endif
        
                            <div class="col-12 mt-1">
                                <small class="text-muted">
                                    @if($laporan->id_pengguna)
                                        Catatan Petugas: {{ $laporan->catatan_petugas }} ({{ $laporan->catatan_petugas }})
                                    @else
                                        <span class="text-warning">-</span>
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
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
                                <tr class="align-middle">
                                    <th class="py-3 px-3">Tanggal Laporan</th>
                                    <th class="py-3 px-3">Tanggal Kejadian</th>
                                    <th class="py-3 px-3">Jenis Laporan</th>
                                    <th class="py-3 px-3">
                                        @if($isUnggas)
                                            Perkembangan
                                        @else
                                            Perubahan
                                            <table class="w-100 mt-1">
                                                <tr>
                                                    <th class="small text-muted border-end" style="width: 50%;">Jantan</th>
                                                    <th class="small text-muted text-center" style="width: 50%;">Betina</th>
                                                </tr>
                                            </table>
                                        @endif
                                    </th>
                                    <th class="py-3 px-3">
                                        Populasi Saat Ini
                                    </th>
                                    @if($isUnggas)
                                        <th class="py-3 px-3">Jumlah Produksi Telur</th>
                                    @endif
                                    <th class="py-3 px-3">Keterangan</th>
                                    <th class="py-3 px-3">Catatan Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanTerbaru as $laporan)
                                <tr class="align-middle cursor-pointer" 
                                    onclick="window.location.href='{{ route('peternak.laporan.show', $laporan) }}'" 
                                    style="cursor: pointer;">
                                    <td class="py-3 px-3">{{ $laporan->tgl_laporan->format('d/m/Y') }}</td>
                                    <td class="text-muted py-3 px-3">{{ $laporan->tgl_kejadian->format('d/m/Y') }}</td>
                                    <td class="py-3 px-3">
                                        <span class="badge
                                            @if($laporan->jenis_laporan == 'lahir') bg-success
                                            @elseif($laporan->jenis_laporan == 'mati') bg-danger
                                            @elseif($laporan->jenis_laporan == 'dijual') bg-info text-muted
                                            @else bg-warning text-muted @endif text-capitalize">
                                            @if($isUnggas && $laporan->jenis_laporan == 'lahir')
                                                Produksi Telur
                                            @else
                                                {{ ucfirst($laporan->jenis_laporan) }}
                                            @endif
                                        </span>
                                    </td>
        
                                    <td class="fw-medium py-3 px-3
                                        @if($laporan->jenis_laporan == 'lahir') text-success
                                        @else text-danger @endif">
                                        @if($isUnggas)
                                            @if($laporan->jenis_laporan == 'lahir')
                                                <i class="bi bi-arrow-up"></i> +{{ $laporan->jantan }} Butir
                                            @else
                                                <i class="bi bi-arrow-down"></i> -{{ $laporan->betina }} Ekor
                                            @endif
                                        @else
                                            <table class="w-100">
                                                <tr>
                                                    <td class="border-end" style="width: 50%;">
                                                        @if($laporan->jenis_laporan == 'lahir')
                                                            <i class="bi bi-arrow-up"></i>+{{ $laporan->jantan }}
                                                        @else
                                                            <i class="bi bi-arrow-down"></i>-{{ $laporan->jantan }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center" style="width: 50%;">
                                                        @if($laporan->jenis_laporan == 'lahir')
                                                            <i class="bi bi-arrow-up"></i>+{{ $laporan->betina }}
                                                        @else
                                                            <i class="bi bi-arrow-down"></i>-{{ $laporan->betina }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif
                                    </td>
        
                                    <td class="py-3 px-3">
                                        @if($isUnggas)
                                            <div>{{ number_format($laporan->populasi_akhir_betina) }} ekor</div>
                                        @else
                                            <div class="fw-medium">{{ number_format($laporan->total_populasi_akhir) }}</div>
                                            <small class="text-muted">J: {{ $laporan->populasi_akhir_jantan }}, B: {{ $laporan->populasi_akhir_betina }}</small>
                                        @endif
                                    </td>
        
                                    @if($isUnggas)
                                    <td class="py-3 px-3">{{ number_format($laporan->populasi_akhir_jantan) }} butir</td>
                                    @endif
        
                                    <td class="text-muted py-3 px-3" style="max-width: 200px;">
                                        <div class="text-truncate">{{ $laporan->keterangan ?: '-' }}</div>
                                    </td>
        
                                    <td class="text-muted py-3 px-3">
                                        @if($laporan->id_pengguna)
                                            <div class="fw-medium text-dark">{{ $laporan->catatan_petugas }}</div>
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
                @if($laporanTerbaru->hasPages())
                <div class="card-footer bg-light border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Menampilkan {{ $laporanTerbaru->firstItem() }} - {{ $laporanTerbaru->lastItem() }} 
                            dari {{ $laporanTerbaru->total() }} laporan
                        </div>
                        <div>
                            {{ $laporanTerbaru->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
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
<style>
    .btn-create-report:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4) !important;
        background: linear-gradient(45deg, #047857, #059669) !important;
    }
    
    .btn-create-report:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(5, 150, 105, 0.3) !important;
    }
    
    .btn-create-report::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-create-report:hover::before {
        left: 100%;
    }

    .cursor-pointer:hover {
        background-color: #f8f9fa !important;
    }

    .hover-bg-light:hover {
        background-color: #f8f9fa !important;
    }
    </style>
<!-- Modal Success -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                </div>
                <h5 class="mb-3">Berhasil!</h5>
                <p class="mb-3" id="successMessage">
                    {{ session('success') ?? 'Berhasil diproses.' }}
                </p>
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
                    <i class="bi bi-x-circle-fill fs-1 text-danger"></i>
                </div>
                <h5 class="mb-3">Error!</h5>
                <p class="mb-3" id="errorMessage">
                    {{ session('error') ?? 'Terjadi kesalahan saat memproses data.' }}
                </p>
                <button type="button" class="btn btn-danger" onclick="closeErrorModal()">OK</button>
            </div>
        </div>
    </div>
</div>
@if(session('success'))
    <script>
        new bootstrap.Modal(document.getElementById('successModal')).show();
    </script>
@endif

@if(session('error'))
    <script>
        new bootstrap.Modal(document.getElementById('errorModal')).show();
    </script>
@endif

@endsection

@push('scripts')
<script>

function openSuccessModal(message) {
    document.getElementById('successMessage').textContent = message;
    new bootstrap.Modal(document.getElementById('successModal')).show();
}

function openErrorModal(message) {
    document.getElementById('errorMessage').textContent = message;
    new bootstrap.Modal(document.getElementById('errorModal')).show();
}

function closeSuccessModal() {
    bootstrap.Modal.getInstance(document.getElementById('successModal')).hide();
}

function closeErrorModal() {
    bootstrap.Modal.getInstance(document.getElementById('errorModal')).hide();
}

</script>
@endpush