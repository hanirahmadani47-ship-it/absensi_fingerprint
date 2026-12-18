<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensi = Absensi::with([
            'mahasiswa',
            'sesiPerkuliahan.jadwalKuliah.mataKuliah',
            'sesiPerkuliahan.jadwalKuliah.dosen',
            'sesiPerkuliahan.jadwalKuliah.kelas',
        ])->latest()->paginate(10);

        return view('absensi.index', compact('absensi'));
    }

    public function show(Absensi $absensi)
    {
        $absensi->load([
            'mahasiswa.kelas',
            'sesiPerkuliahan.jadwalKuliah.mataKuliah',
            'sesiPerkuliahan.jadwalKuliah.dosen',
            'sesiPerkuliahan.jadwalKuliah.kelas',
        ]);

        return view('absensi.show', compact('absensi'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'waktu_absensi' => 'nullable|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi->update($validated);

        return redirect()->route('absensi.show', $absensi->id)
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}
