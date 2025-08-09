@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Buat Akun</h4>
                </div>
                <div class="card-body">
                    <form id="createAccountForm" action="{{ route('admin.manajer-akun.store') }}" method="POST">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <!-- Role Selection -->
                        <div class="mb-4">
                            <label for="role" class="form-label fw-bold">Akun apa yang ingin dibuat?</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                                <option value="peternak">Peternak</option>
                            </select>
                        </div>

                        <!-- Non-Peternak Form -->
                        <div id="nonPeternakForm" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input type="text" class="form-control" id="nama" name="nama" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password" name="password" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                                <i class="bi bi-eye" id="password-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Peternak Form -->
                        <div id="peternakForm" style="display: none;">
                            <div class="mb-4">
                                <label for="kelompok_option" class="form-label fw-bold">Pilih Kelompok</label>
                                <select class="form-select" id="kelompok_option" name="kelompok_option">
                                    <option value="">Pilih Opsi</option>
                                    @if($kelompok->count() > 0)
                                        @foreach($kelompok as $k)
                                            <option value="existing" data-kelompok-id="{{ $k->id_kelompok }}">{{ $k->nama_kelompok }}</option>
                                        @endforeach
                                    @endif
                                    <option value="new">Buat Kelompok Baru</option>
                                </select>
                            </div>

                            <!-- Existing Group Form -->
                            <div id="existingGroupForm" style="display: none;">
                                <input type="hidden" id="id_kelompok" name="id_kelompok">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Nama</label>
                                            <input type="text" class="form-control" name="nama" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Lahir</label>
                                            <input type="date" class="form-control" name="tgl_lahir" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Username</label>
                                            <input type="text" class="form-control" name="username" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="password" id="existing-password" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('existing-password')">
                                                    <i class="bi bi-eye" id="existing-password-icon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Jabatan</label>
                                            <select class="form-select" name="jabatan" required>
                                                <option value="sekretaris">Sekretaris</option>
                                                <option value="bendahara">Bendahara</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- New Group Form -->
                            <div id="newGroupForm" style="display: none;">
                                <!-- Data Kelompok -->
                                <div class="card mb-4">
                                    <div class="card-header bg-secondary text-white">
                                        <h5 class="mb-0">Data Kelompok</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Kelompok</label>
                                                    <input type="text" class="form-control" name="nama_kelompok">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Kecamatan</label>
                                                    <input type="text" class="form-control" name="kecamatan">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Desa</label>
                                                    <input type="text" class="form-control" name="desa">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Alamat</label>
                                                    <input type="text" class="form-control" name="alamat">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">SK Pembentukan</label>
                                                    <input type="text" class="form-control" name="sk_pembentukan">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal Pembentukan</label>
                                                    <input type="date" class="form-control" name="tgl_pembentukan">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Data Peternak -->
                                <div class="card mb-4">
                                    <div class="card-header bg-secondary text-white">
                                        <h5 class="mb-0">Data Peternak</h5>
                                    </div>
                                    <div class="card-body">
                                        @for($i = 0; $i < 3; $i++)
                                            <div class="mb-4">
                                                <h6 class="text-primary">{{ ['Ketua', 'Sekretaris', 'Bendahara'][$i] }}</h6>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama</label>
                                                            <input type="text" class="form-control" name="peternak_{{ $i }}_nama">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal Lahir</label>
                                                            <input type="date" class="form-control" name="peternak_{{ $i }}_tgl_lahir">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Username</label>
                                                            <input type="text" class="form-control" name="peternak_{{ $i }}_username">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Password</label>
                                                            <div class="input-group">
                                                                <input type="password" class="form-control" name="peternak_{{ $i }}_password" id="peternak-{{ $i }}-password">
                                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('peternak-{{ $i }}-password')">
                                                                    <i class="bi bi-eye" id="peternak-{{ $i }}-password-icon"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Anggota Kelompok -->
                                <div class="card mb-4">
                                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Anggota Kelompok</h5>
                                        <button type="button" class="btn btn-sm btn-success" id="addAnggota">
                                            <i class="bi bi-plus-lg"></i> Tambah Anggota
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="anggotaContainer">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <input type="text" class="form-control" name="nama_anggota[]" placeholder="Nama Anggota 1">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <input type="text" class="form-control" name="nama_anggota[]" placeholder="Nama Anggota 2">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Bantuan -->
                                <div class="card mb-4">
                                    <div class="card-header bg-secondary text-white">
                                        <h5 class="mb-0">Detail Bantuan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Tahun Anggaran</label>
                                                    <input type="number" class="form-control" name="tahun_anggaran">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Sumber Dana</label>
                                                    <input type="text" class="form-control" name="sumber_dana">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Nomor Proposal</label>
                                                    <input type="text" class="form-control" name="nomor_proposal">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal Proposal</label>
                                                    <input type="date" class="form-control" name="tgl_proposal">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">NPHD</label>
                                                    <input type="text" class="form-control" name="nphd">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Nomor NPHD</label>
                                                    <input type="text" class="form-control" name="nomor_nphd">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Nomor BA Serah Terima</label>
                                                    <input type="text" class="form-control" name="nomor_ba_serah_terima">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal BA Serah Terima</label>
                                                    <input type="date" class="form-control" name="tgl_ba_serah_terima">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Jenis Ternak</label>
                                                    <select class="form-select" name="jenis_ternak" id="jenis_ternak">
                                                        <option value="sapi">Sapi</option>
                                                        <option value="sapi_perah">Sapi Perah</option>
                                                        <option value="kerbau">Kerbau</option>
                                                        <option value="domba">Domba</option>
                                                        <option value="kambing">Kambing</option>
                                                        <option value="unggas_petelur">Unggas Petelur</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <!-- Populasi Normal -->
                                            <div id="populasiNormal">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Populasi Awal Jantan</label>
                                                        <input type="number" class="form-control" name="populasi_awal_jantan" id="populasi_jantan" min="0">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Populasi Awal Betina</label>
                                                        <input type="number" class="form-control" name="populasi_awal_betina" id="populasi_betina" min="0">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Populasi Unggas -->
                                            <div id="populasiUnggas" style="display: none;">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Populasi Awal</label>
                                                        <input type="number" class="form-control" name="populasi_awal" id="populasi_unggas" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.manajer-akun.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal">
                                Buat Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Anda yakin rincian informasi akun sudah benar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                <button type="button" class="btn btn-primary" id="confirmSubmit">Ya</button>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const passwordIcon = document.getElementById(inputId + '-icon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('bi-eye');
        passwordIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('bi-eye-slash');
        passwordIcon.classList.add('bi-eye');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const nonPeternakForm = document.getElementById('nonPeternakForm');
    const peternakForm = document.getElementById('peternakForm');
    const kelompokOption = document.getElementById('kelompok_option');
    const existingGroupForm = document.getElementById('existingGroupForm');
    const newGroupForm = document.getElementById('newGroupForm');
    const jenisTernak = document.getElementById('jenis_ternak');
    const populasiNormal = document.getElementById('populasiNormal');
    const populasiUnggas = document.getElementById('populasiUnggas');
    const addAnggotaBtn = document.getElementById('addAnggota');
    const anggotaContainer = document.getElementById('anggotaContainer');
    let anggotaCount = 2;

    roleSelect.addEventListener('change', function() {
        if (this.value === 'peternak') {
            nonPeternakForm.style.display = 'none';
            peternakForm.style.display = 'block';
            // Disable non-peternak inputs
            nonPeternakForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = true;
            });
            // Enable peternak inputs
            peternakForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = false;
            });
        } else if (this.value) {
            nonPeternakForm.style.display = 'block';
            peternakForm.style.display = 'none';
            // Enable non-peternak inputs
            nonPeternakForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = false;
            });
            // Disable peternak inputs
            peternakForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = true;
            });
        }
    });

    kelompokOption.addEventListener('change', function() {
        if (this.value === 'existing') {
            const selectedOption = this.options[this.selectedIndex];
            const kelompokId = selectedOption.getAttribute('data-kelompok-id');
            document.getElementById('id_kelompok').value = kelompokId;
            
            existingGroupForm.style.display = 'block';
            newGroupForm.style.display = 'none';
            
            // Enable existing group form inputs
            existingGroupForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = false;
            });
            
            // Disable new group form inputs
            newGroupForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = true;
            });
            
        } else if (this.value === 'new') {
            existingGroupForm.style.display = 'none';
            newGroupForm.style.display = 'block';
            
            // Disable existing group form inputs
            existingGroupForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = true;
            });
            
            // Enable new group form inputs
            newGroupForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = false;
            });
            
        } else {
            existingGroupForm.style.display = 'none';
            newGroupForm.style.display = 'none';
            
            // Disable both forms
            existingGroupForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = true;
            });
            newGroupForm.querySelectorAll('input, select').forEach(input => {
                input.disabled = true;
            });
        }
    });

    jenisTernak.addEventListener('change', function() {
        if (this.value === 'unggas_petelur') {
            populasiNormal.style.display = 'none';
            populasiUnggas.style.display = 'block';
            
            // Disable populasi normal inputs
            populasiNormal.querySelectorAll('input').forEach(input => {
                input.disabled = true;
                input.removeAttribute('required');
                input.value = '';
            });
            
            // Enable populasi unggas inputs
            populasiUnggas.querySelectorAll('input').forEach(input => {
                input.disabled = false;
                input.setAttribute('required', 'required');
            });
            
        } else {
            populasiNormal.style.display = 'block';
            populasiUnggas.style.display = 'none';
            
            // Enable populasi normal inputs
            populasiNormal.querySelectorAll('input').forEach(input => {
                input.disabled = false;
                input.setAttribute('required', 'required');
            });
            
            // Disable populasi unggas inputs
            populasiUnggas.querySelectorAll('input').forEach(input => {
                input.disabled = true;
                input.removeAttribute('required');
                input.value = ''; 
            });
        }
    });

    addAnggotaBtn.addEventListener('click', function() {
        if (anggotaCount < 30) {
            anggotaCount++;
            const newRow = document.createElement('div');
            newRow.className = 'row mb-3';
            newRow.innerHTML = `
                <div class="col-md-6">
                    <input type="text" class="form-control" name="nama_anggota[]" placeholder="Nama Anggota ${anggotaCount}">
                </div>
                <div class="col-md-2 mt-1 ms-1">
                    <button type="button" class="btn btn-danger btn-sm remove-anggota">Hapus</button>
                </div>
            `;
            anggotaContainer.appendChild(newRow);

            newRow.querySelector('.remove-anggota').addEventListener('click', function() {
                newRow.remove();
                anggotaCount--;
            });
        }
    });

    document.getElementById('confirmSubmit').addEventListener('click', function() {
        document.getElementById('createAccountForm').submit();
    });

    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });
});
</script>
@endsection