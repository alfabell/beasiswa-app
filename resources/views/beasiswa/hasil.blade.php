@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h4 class="mb-0">Hasil Pendaftaran</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Semester</th>
                        <th>IPK</th>
                        <th>Jenis Beasiswa</th>
                        <th>Berkas</th>
                        <th>Status Ajuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftars as $key => $pendaftar)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pendaftar->nama }}</td>
                            <td>{{ $pendaftar->email }}</td>
                            <td>{{ $pendaftar->nomor_hp }}</td>
                            <td>{{ $pendaftar->semester }}</td>
                            <td>{{ $pendaftar->ipk }}</td>
                            <td>{{ $pendaftar->jenis_beasiswa }}</td>
                            <td>
                                <!-- Bisa menampilkan link/nama file -->
                                <a href="{{ asset('uploads/' . $pendaftar->berkas_syarat) }}" target="_blank">Lihat Berkas</a>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ $pendaftar->status_ajuan }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection