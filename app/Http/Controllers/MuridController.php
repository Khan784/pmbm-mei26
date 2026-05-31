<?php

namespace App\Http\Controllers;

use App\Exports\MuridBarusExport;
use App\Models\MuridBaru;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MuridController extends Controller
{
    /**
     * Halaman utama / landing page
     */
    public function index()
    {
        $totalMurid   = MuridBaru::count();
        $totalDiterima = MuridBaru::where('status', 'Diterima')->count();
        return view('murid.index', compact('totalMurid', 'totalDiterima'));
    }

    /**
     * Form pendaftaran murid baru
     */
    public function create()
    {
        return view('murid.create');
    }

    /**
     * Simpan data pendaftaran
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:100',
            'nisn'           => 'required|digits:10|unique:murid_barus,nisn',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'kelas'          => 'required|string',
            'tempat_lahir'   => 'required|string|max:100',
            'tanggal_lahir'  => 'required|date|before:today',
            'agama'          => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'asal_sekolah'   => 'nullable|string|max:150',
            'alamat'         => 'required|string',
            'nama_ayah'      => 'nullable|string|max:100',
            'nama_ibu'       => 'nullable|string|max:100',
            'pekerjaan_ortu' => 'nullable|string|max:100',
            'telepon'        => 'required|string|max:20',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_lengkap.required'  => 'Nama lengkap wajib diisi.',
            'nisn.required'          => 'NISN wajib diisi.',
            'nisn.digits'            => 'NISN harus 10 digit angka.',
            'nisn.unique'            => 'NISN sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'kelas.required'         => 'Kelas wajib dipilih.',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before'   => 'Tanggal lahir harus sebelum hari ini.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'telepon.required'       => 'No. telepon wajib diisi.',
            'foto.image'             => 'File harus berupa gambar.',
            'foto.max'               => 'Ukuran foto maksimal 2MB.',
        ]);

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('murid-foto', 'public');
        }

        $validated['status'] = 'Pending';

        MuridBaru::create($validated);

        return redirect()->route('murid.sukses')->with('nama', $validated['nama_lengkap']);
    }

    /**
     * Halaman sukses pendaftaran
     */
    public function sukses()
    {
        return view('murid.sukses');
    }

    /**
     * Cek status pendaftaran berdasarkan NISN
     */
    public function cekStatus(Request $request)
    {
        $murid = null;
        $nisn  = $request->input('nisn');

        if ($nisn) {
            $murid = MuridBaru::where('nisn', $nisn)->first();
        }

        return view('murid.cek-status', compact('murid', 'nisn'));
    }

    public function export()
    {
        return Excel::download(new MuridBarusExport(), 'murid-barus-' . now()->format('Ymd-His') . '.xlsx');
        // return "Hello World";
    }

    public function print(MuridBaru $murid)
    {
        return view('murid.print', compact('murid'));
    }
}
