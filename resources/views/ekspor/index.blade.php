@extends('layouts.app')

@section('title', 'Ekspor Data')

@section('content')
<div class="container-fluid px-3 px-md-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold my-3">
                    <i class="bi bi-download me-2"></i>Ekspor Data
                </h4>
            </div>

            <div class="row g-4 justify-content-center ekspor-card-wrapper">
                <!-- Ekspor Data Kelompok -->
                <div class="col-6 col-md-6 col-lg-5">
                    <div class="card shadow-sm h-100 ekspor-card" data-bs-toggle="modal" data-bs-target="#eksporModal" data-type="kelompok" data-title="Ekspor Data Kelompok Peternak">
                        <div class="card-body text-center d-flex flex-column justify-content-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-2">Data Kelompok Peternak</h5>
                            <p class="card-text text-muted small">Ekspor data lengkap kelompok peternak beserta detail bantuan dan anggota</p>
                        </div>
                    </div>
                </div>

                <!-- Ekspor Rekap Semua -->
                <div class="col-6 col-md-6 col-lg-5">
                    <div class="card shadow-sm h-100 ekspor-card" data-bs-toggle="modal" data-bs-target="#eksporModal" data-type="rekap-semua" data-title="Ekspor Rekap Laporan Semua Kelompok">
                        <div class="card-body text-center d-flex flex-column justify-content-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-collection-fill text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-2">Rekap Laporan Semua Kelompok</h5>
                            <p class="card-text text-muted small">Ekspor rekap laporan perkembangan ternak dari semua kelompok</p>
                        </div>
                    </div>
                </div>

                <!-- Ekspor Rekap Per Kelompok -->
                <div class="col-6 col-md-6 col-lg-5">
                    <div class="card shadow-sm h-100 ekspor-card" data-bs-toggle="modal" data-bs-target="#eksporModal" data-type="rekap-per-kelompok" data-title="Ekspor Rekap Laporan Per Kelompok">
                        <div class="card-body text-center d-flex flex-column justify-content-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-graph-up text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-2">Rekap Laporan Per Kelompok</h5>
                            <p class="card-text text-muted small">Ekspor rekap detail laporan per kelompok</p>
                        </div>
                    </div>
                </div>

                <!-- Ekspor Data Akun -->
                <div class="col-6 col-md-6 col-lg-5">
                    <div class="card shadow-sm h-100 ekspor-card" data-bs-toggle="modal" data-bs-target="#eksporModal" data-type="akun" data-title="Ekspor Data Akun Pengguna">
                        <div class="card-body text-center d-flex flex-column justify-content-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-person-lines-fill text-info" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-2">Data Akun Pengguna</h5>
                            <p class="card-text text-muted small">Ekspor data seluruh akun pengguna sistem</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ekspor -->
<div class="modal fade" id="eksporModal" tabindex="-1" aria-labelledby="eksporModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="eksporModalLabel">Ekspor Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="eksporForm">
                    <div id="filterTahun" class="mb-4">
                        <label for="tahunSelect" class="form-label fw-semibold">Filter Tahun Anggaran</label>
                        <select class="form-select" id="tahunSelect" name="tahun_anggaran" required>
                            <option value="">Pilih Tahun Anggaran</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-danger btn-lg" id="downloadPdf" disabled>
                            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Unduh PDF
                        </button>
                        <button type="button" class="btn btn-success btn-lg" id="downloadXlsx" disabled>
                            <i class="bi bi-file-earmark-excel-fill me-2"></i>Unduh XLSX
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.ekspor-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    min-height: 200px;
}

.ekspor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    border-color: var(--bs-primary);
}

.ekspor-card .card-body {
    min-height: 180px;
}

@media (max-width: 768px) {
    .ekspor-card .card-body {
        min-height: 150px;
        padding: 1.5rem !important;
    }
    
    .ekspor-card i {
        font-size: 2.5rem !important;
    }

    .ekspor-card-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem; /* jarak antar kotak */
    }
    .ekspor-card-wrapper > div {
        flex: 0 0 calc(50% - 0.5rem); /* lebar 2 kolom */
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentType = '';
    
    // Handle card clicks
    document.querySelectorAll('.ekspor-card').forEach(card => {
        card.addEventListener('click', function() {
            currentType = this.dataset.type;
            document.getElementById('eksporModalLabel').textContent = this.dataset.title;
            
            // Show/hide year filter
            const filterTahun = document.getElementById('filterTahun');
            const tahunSelect = document.getElementById('tahunSelect');
            const downloadButtons = document.querySelectorAll('#downloadPdf, #downloadXlsx');
            
            if (currentType === 'akun') {
                filterTahun.style.display = 'none';
                tahunSelect.removeAttribute('required');
                downloadButtons.forEach(btn => btn.disabled = false);
            } else {
                filterTahun.style.display = 'block';
                tahunSelect.setAttribute('required', 'required');
                downloadButtons.forEach(btn => btn.disabled = true);
                loadYears();
            }
        });
    });
    
    // Load years
    function loadYears() {
       fetch('/ekspor-data/years')
           .then(response => response.json())
           .then(years => {
               const select = document.getElementById('tahunSelect');
               select.innerHTML = '<option value="">Pilih Tahun Anggaran</option>';
               years.forEach(year => {
                   select.innerHTML += `<option value="${year}">${year}</option>`;
               });
           })
           .catch(error => {
               console.error('Error loading years:', error);
               alert('Gagal memuat data tahun anggaran');
           });
   }
   
   // Handle year selection
   document.getElementById('tahunSelect').addEventListener('change', function() {
       const downloadButtons = document.querySelectorAll('#downloadPdf, #downloadXlsx');
       if (this.value) {
           downloadButtons.forEach(btn => btn.disabled = false);
       } else {
           downloadButtons.forEach(btn => btn.disabled = true);
       }
   });
   
   // Handle download buttons
   document.getElementById('downloadPdf').addEventListener('click', function() {
       download('pdf');
   });
   
   document.getElementById('downloadXlsx').addEventListener('click', function() {
       download('xlsx');
   });
   
   function download(format) {
       const tahun = document.getElementById('tahunSelect').value;
       
       if (currentType !== 'akun' && !tahun) {
           alert('Silakan pilih tahun anggaran terlebih dahulu');
           return;
       }
       
       // Create form and submit
       const form = document.createElement('form');
       form.method = 'POST';
       form.action = `/ekspor-data/${currentType}`;
       
       // Add CSRF token
       const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
       const csrfInput = document.createElement('input');
       csrfInput.type = 'hidden';
       csrfInput.name = '_token';
       csrfInput.value = csrfToken;
       form.appendChild(csrfInput);
       
       // Add format
       const formatInput = document.createElement('input');
       formatInput.type = 'hidden';
       formatInput.name = 'format';
       formatInput.value = format;
       form.appendChild(formatInput);
       
       // Add tahun if needed
       if (currentType !== 'akun') {
           const tahunInput = document.createElement('input');
           tahunInput.type = 'hidden';
           tahunInput.name = 'tahun_anggaran';
           tahunInput.value = tahun;
           form.appendChild(tahunInput);
       }
       
       document.body.appendChild(form);
       form.submit();
       document.body.removeChild(form);
       
       // Close modal after download
       setTimeout(() => {
           const modal = bootstrap.Modal.getInstance(document.getElementById('eksporModal'));
           modal.hide();
       }, 1000);
   }
});
</script>
@endsection