<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class BeasiswaController extends Controller
{
    // 1. Tampilan Syarat Beasiswa
    public function index()
    {
        return view('beasiswa.syarat');
    }

    // 2. Tampilan Form Daftar
    public function create()
    {
        // Asumsi IPK dari sistem
        $ipk = 2.8; 
        
        return view('beasiswa.daftar', compact('ipk'));
    }

    // 3. Proses Simpan Pendaftaran
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_hp' => 'required|numeric',
            'semester' => 'required|numeric|between:1,8',
            'jenis_beasiswa' => 'required|string',
            'berkas' => 'required|mimes:pdf,jpg,jpeg,zip|max:2048'
        ]);

        // Proses unggah file
        $nama_file = null;
        if($request->hasFile('berkas')){
            $berkas = $request->file('berkas');
            $nama_file = time() . '_' . $berkas->getClientOriginalName();
            $berkas->move(public_path('uploads'), $nama_file);
        }

        // Simpan data ke database
        Pendaftaran::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'semester' => $request->semester,
            'ipk' => $request->ipk,
            'jenis_beasiswa' => $request->jenis_beasiswa,
            'berkas_syarat' => $nama_file,
            'status_ajuan' => 'belum di verifikasi'
        ]);

        return redirect()->route('beasiswa.hasil')->with('success', 'Pendaftaran berhasil dikirim!');
    }

    // 4. Tampilan Hasil
    public function hasil()
    {
        $pendaftars = Pendaftaran::all();
        return view('beasiswa.hasil', compact('pendaftars'));
    }
}
