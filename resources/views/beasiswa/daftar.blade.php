@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h4 class="mb-0">Form Registrasi Beasiswa</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('beasiswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Masukkan form-form sesuai urutan soal -->
            <div class="mb-3 row">
                <label for="nama" class="col-sm-3 col-form-label">Masukkan Nama</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
            </div>

            <!-- Email format dicek otomatis dengan type="email" -->
            <div class="mb-3 row">
                <label for="email" class="col-sm-3 col-form-label">Masukkan Email</label>
                <div class="col-sm-9">
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
            </div>

            <!-- Nomor HP format number -->
            <div class="mb-3 row">
                <label for="nomor_hp" class="col-sm-3 col-form-label">Nomor HP</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control" id="nomor_hp" name="nomor_hp" required>
                </div>
            </div>

            <!-- Semester Dropdown 1-8 -->
            <div class="mb-3 row">
                <label for="semester" class="col-sm-3 col-form-label">Semester saat ini</label>
                <div class="col-sm-9">
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="">-- Pilih Semester --</option>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}">Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <!-- IPK terisi otomatis (readonly) -->
            <div class="mb-3 row">
                <label for="ipk" class="col-sm-3 col-form-label">IPK Terakhir</label>
                <div class="col-sm-9">
                    <input type="number" step="0.01" class="form-control" id="ipk" name="ipk" value="{{ $ipk }}" readonly>
                </div>
            </div>

            <!-- Jenis Beasiswa -->
            <div class="mb-3 row">
                <label for="jenis_beasiswa" class="col-sm-3 col-form-label">Pilihan Beasiswa</label>
                <div class="col-sm-9">
                    <select class="form-select" id="jenis_beasiswa" name="jenis_beasiswa" required>
                        <option value="">-- Pilih Beasiswa --</option>
                        <option value="Beasiswa Akademik">Beasiswa Akademik</option>
                        <option value="Beasiswa Non-Akademik">Beasiswa Non-Akademik</option>
                    </select>
                </div>
            </div>

            <!-- Upload Berkas (pdf/jpg/zip) -->
            <div class="mb-3 row">
                <label for="berkas" class="col-sm-3 col-form-label">Upload Berkas Syarat</label>
                <div class="col-sm-9">
                    <input class="form-control" type="file" id="berkas" name="berkas" accept=".pdf,.jpg,.jpeg,.zip" required>
                    <small class="text-muted">Upload berkas dengan format pdf, jpg, atau zip maksimal 2MB.</small>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary" id="btn_daftar">Daftar</button>
                    <a href="{{ route('beasiswa.syarat') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ambil elemen berdasarkan ID
        const ipkField = document.getElementById('ipk');
        const jenisBeasiswaField = document.getElementById('jenis_beasiswa');
        const berkasField = document.getElementById('berkas');
        const btnDaftar = document.getElementById('btn_daftar');
        
        // Ambil nilai IPK yang dari controller
        const ipkValue = parseFloat(ipkField.value);

        // Aturan Logika No. 6 dan 7: Jika IPK di bawah 3.0 maka form didisable
        if(ipkValue < 3.0) {
            jenisBeasiswaField.disabled = true;
            berkasField.disabled = true;
            btnDaftar.disabled = true;
        } else {
            // Aturan Logika No. 7: Fokus otomatis ke pilihan beasiswa jika IPK >= 3.0
            jenisBeasiswaField.focus();
        }
    });
</script>
@endsection