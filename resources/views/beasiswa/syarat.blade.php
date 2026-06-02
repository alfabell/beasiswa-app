@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h4 class="mb-0">Pilihan & Syarat Beasiswa</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <!-- Pilihan 1 -->
                <div class="card border-primary mb-3">
                    <div class="card-header bg-primary text-white">Beasiswa Akademik</div>
                    <div class="card-body">
                        <p class="card-text">Beasiswa yang diberikan untuk mahasiswa berprestasi di bidang akademik dengan ketentuan:</p>
                        <ul>
                            <li>Mahasiswa aktif semester 1 hingga 8.</li>
                            <li>Wajib memiliki IPK Minimal 3.0.</li>
                            <li>Melampirkan berkas berupa transkrip nilai, KTM, dan KTP.</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Pilihan 2 -->
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">Beasiswa Non-Akademik</div>
                    <div class="card-body">
                        <p class="card-text">Beasiswa yang diberikan untuk mahasiswa berprestasi di bidang non-akademik (Olahraga, Seni, dll) dengan ketentuan:</p>
                        <ul>
                            <li>Mahasiswa aktif semester 1 hingga 8.</li>
                            <li>Wajib memiliki IPK Minimal 3.0.</li>
                            <li>Melampirkan sertifikat/piagam penghargaan tingkat Nasional/Internasional.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection