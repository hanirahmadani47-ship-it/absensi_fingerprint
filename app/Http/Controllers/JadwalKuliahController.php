<?php

namespace App\Http\Controllers;

use App\Models\JadwalKuliah;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class JadwalKuliahController extends Controller
{
    public function index()
    {
        $jadwalKuliah = JadwalKuliah::with([
            'dosen',
            'kelas',
            'mataKuliah'
        ])->latest()->paginate(10);

        return view('jadwal_kuliah.index', compact('jadwalKuliah'));
    }

    public function create()
    {
        $dosen = Dosen::orderBy('nama')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();

        return view('jadwal_kuliah.create', compact(
            'dosen',
            'kelas',
            'mataKuliah'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosen,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:100',
        ]);

        JadwalKuliah::create($validated);

        return redirect()
            ->route('jadwal_kuliah.index')
            ->with('success', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function show(JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->load(['dosen', 'kelas', 'mataKuliah']);

        return view('jadwal_kuliah.show', compact('jadwalKuliah'));
    }

    public function edit(JadwalKuliah $jadwalKuliah)
    {
        $dosen = Dosen::orderBy('nama')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();

        return view('jadwal_kuliah.edit', compact(
            'jadwalKuliah',
            'dosen',
            'kelas',
            'mataKuliah'
        ));
    }

    public function update(Request $request, JadwalKuliah $jadwalKuliah)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosen,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:100',
        ]);

        $jadwalKuliah->update($validated);

        return redirect()
            ->route('jadwal_kuliah.index')
            ->with('success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->delete();

        return redirect()
            ->route('jadwal_kuliah.index')
            ->with('success', 'Jadwal kuliah berhasil dihapus.');
    }
}
