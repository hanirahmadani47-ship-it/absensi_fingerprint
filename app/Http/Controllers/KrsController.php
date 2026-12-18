<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\JadwalKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KrsController extends Controller
{
    // Menampilkan daftar jadwal dan KRS mahasiswa
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Akun mahasiswa belum terhubung.');
        }

        $tahunAkademik = '2026/2027';
        $semester = 'Ganjil';

        $jadwalTersedia = JadwalKuliah::with([
            'mataKuliah',
            'dosen',
            'kelas',
        ])
            ->whereHas('mataKuliah')
            ->whereHas('dosen')
            ->whereDoesntHave('krs', function ($query) use (
                $mahasiswa,
                $tahunAkademik,
                $semester
            ) {
                $query->where('mahasiswa_id', $mahasiswa->id)
                    ->where('tahun_akademik', $tahunAkademik)
                    ->where('semester', $semester)
                    ->where('status', 'disetujui');
            })
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $pengajuanSaya = Krs::with([
            'jadwalKuliah.mataKuliah',
            'jadwalKuliah.dosen',
            'jadwalKuliah.kelas',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('tahun_akademik', $tahunAkademik)
            ->where('semester', $semester)
            ->latest()
            ->get();

        return view('krs.index', compact(
            'mahasiswa',
            'jadwalTersedia',
            'pengajuanSaya',
            'tahunAkademik',
            'semester'
        ));
    }

    // Mahasiswa mengajukan mata kuliah
    public function store(Request $request)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Akun mahasiswa belum terhubung.');
        }

        $validated = $request->validate([
            'jadwal_kuliah_id' => ['required', 'exists:jadwal_kuliah,id'],
        ]);

        $tahunAkademik = '2026/2027';
        $semester = 'Ganjil';

        $jadwal = JadwalKuliah::with('mataKuliah')
            ->findOrFail($validated['jadwal_kuliah_id']);

        $sudahMengajukan = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('jadwal_kuliah_id', $jadwal->id)
            ->where('tahun_akademik', $tahunAkademik)
            ->where('semester', $semester)
            ->exists();

        if ($sudahMengajukan) {
            return back()->with('error', 'Mata kuliah ini sudah pernah diajukan.');
        }

        Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'jadwal_kuliah_id' => $jadwal->id,
            'tahun_akademik' => $tahunAkademik,
            'semester' => $semester,
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Pengajuan mata kuliah berhasil dikirim.');
    }

    // Menampilkan pengajuan KRS untuk dosen
    public function persetujuan()
    {
        $dosen = auth()->user()->dosen;

        if (!$dosen) {
            abort(403, 'Akun dosen belum terhubung.');
        }

        $pengajuan = Krs::with([
            'mahasiswa',
            'jadwalKuliah.mataKuliah',
            'jadwalKuliah.kelas',
        ])
            ->whereHas('jadwalKuliah', function ($query) use ($dosen) {
                $query->where('dosen_id', $dosen->id);
            })
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('krs.persetujuan', compact('pengajuan'));
    }

    // Dosen menyetujui atau menolak pengajuan
    public function updateStatus(Request $request, Krs $kr)
    {
        $dosen = auth()->user()->dosen;

        if (!$dosen) {
            abort(403, 'Akun dosen belum terhubung.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $milikDosen = $kr->jadwalKuliah()
            ->where('dosen_id', $dosen->id)
            ->exists();

        if (!$milikDosen || $kr->status !== 'menunggu') {
            abort(403, 'Pengajuan ini tidak dapat diproses.');
        }

        DB::transaction(function () use ($kr, $validated) {
            $kr->update([
                'status' => $validated['status'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
