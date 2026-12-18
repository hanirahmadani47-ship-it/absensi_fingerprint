<?php

namespace App\Http\Controllers;

use App\Models\SesiPerkuliahan;
use App\Models\JadwalKuliah;
use App\Models\Perangkat;
use Illuminate\Http\Request;

class SesiPerkuliahanController extends Controller
{
    public function index()
    {
        $sesi = SesiPerkuliahan::with([
            'jadwalKuliah.mataKuliah',
            'jadwalKuliah.dosen',
            'jadwalKuliah.kelas',
            'perangkat'
        ])->latest()->paginate(10);

        return view('sesi_perkuliahan.index', compact('sesi'));
    }

    public function create()
    {
        $jadwalKuliah = JadwalKuliah::with([
            'mataKuliah',
            'dosen',
            'kelas'
        ])->get();

        $perangkat = Perangkat::where('status', 'aktif')->get();

        return view('sesi_perkuliahan.create', compact(
            'jadwalKuliah',
            'perangkat'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_kuliah_id' => 'required|exists:jadwal_kuliah,id',
            'perangkat_id' => 'required|exists:perangkat,id',
            'pertemuan_ke' => 'required|integer|min:1|max:20',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $validated['status'] = 'belum_dibuka';

        SesiPerkuliahan::create($validated);

        return redirect()->route('sesi-perkuliahan.index')
            ->with('success', 'Sesi perkuliahan berhasil dibuat.');
    }

    public function show(SesiPerkuliahan $sesiPerkuliahan)
    {
        $sesiPerkuliahan->load([
            'jadwalKuliah.mataKuliah',
            'jadwalKuliah.dosen',
            'jadwalKuliah.kelas',
            'perangkat',
            'absensi.mahasiswa'
        ]);

        return view('sesi_perkuliahan.show', compact('sesiPerkuliahan'));
    }

    public function buka(SesiPerkuliahan $sesiPerkuliahan)
    {
        if ($sesiPerkuliahan->status !== 'belum_dibuka') {
            return back()->with('error', 'Sesi tidak dapat dibuka.');
        }

        $sesiPerkuliahan->update([
            'status' => 'berlangsung',
            'jam_mulai' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Sesi absensi berhasil dibuka.');
    }

    public function tutup(SesiPerkuliahan $sesiPerkuliahan)
    {
        if ($sesiPerkuliahan->status !== 'berlangsung') {
            return back()->with('error', 'Sesi belum berlangsung.');
        }

        $sesiPerkuliahan->update([
            'status' => 'selesai',
            'jam_selesai' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Sesi absensi berhasil ditutup.');
    }
}
