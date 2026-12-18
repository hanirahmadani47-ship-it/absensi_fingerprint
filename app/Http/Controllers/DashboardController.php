<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\JadwalKuliah;
use App\Models\Perangkat;
use App\Models\SesiPerkuliahan;
use App\Models\Absensi;

class DashboardController extends Controller
{
    // Dashboard Admin
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalKelas = Kelas::count();
        $totalMataKuliah = MataKuliah::count();
        $totalJadwal = JadwalKuliah::count();
        $totalPerangkat = Perangkat::count();

        $sesiBerlangsung = SesiPerkuliahan::where(
            'status', 'berlangsung'
        )->count();

        $totalAbsensiHariIni = Absensi::whereDate(
            'waktu_absensi', today()
        )->count();

        $absensiTerbaru = Absensi::with([
            'mahasiswa',
            'sesiPerkuliahan.jadwalKuliah.mataKuliah',
        ])->latest('waktu_absensi')->take(5)->get();

        return view('dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalKelas',
            'totalMataKuliah',
            'totalJadwal',
            'totalPerangkat',
            'sesiBerlangsung',
            'totalAbsensiHariIni',
            'absensiTerbaru'
        ));
    }

    // Dashboard Dosen
    public function dosen()
    {
        $dosen = auth()->user()->dosen;

        if (!$dosen) {
            return view('dashboard.dosen', [
                'dosen' => null,
                'jadwalSaya' => collect(),
                'totalJadwal' => 0,
                'sesiBerlangsung' => 0,
                'totalAbsensiHariIni' => 0,
                'absensiTerbaru' => collect(),
            ]);
        }

        $jadwalSaya = JadwalKuliah::with([
            'mataKuliah',
            'kelas',
        ])
            ->where('dosen_id', $dosen->id)
            ->orderByRaw("
                FIELD(hari, 'Senin', 'Selasa', 'Rabu',
                'Kamis', 'Jumat', 'Sabtu', 'Minggu')
            ")
            ->orderBy('jam_mulai')
            ->get();

        $totalJadwal = $jadwalSaya->count();

        $sesiBerlangsung = SesiPerkuliahan::where(
            'status', 'berlangsung'
        )->whereHas('jadwalKuliah', function ($query) use ($dosen) {
            $query->where('dosen_id', $dosen->id);
        })->count();

        $totalAbsensiHariIni = Absensi::whereDate(
            'waktu_absensi', today()
        )->whereHas('sesiPerkuliahan.jadwalKuliah', function ($query) use ($dosen) {
            $query->where('dosen_id', $dosen->id);
        })->count();

        $absensiTerbaru = Absensi::with([
            'mahasiswa',
            'sesiPerkuliahan.jadwalKuliah.mataKuliah',
            'sesiPerkuliahan.jadwalKuliah.kelas',
        ])->whereHas('sesiPerkuliahan.jadwalKuliah', function ($query) use ($dosen) {
            $query->where('dosen_id', $dosen->id);
        })
            ->latest('waktu_absensi')
            ->take(10)
            ->get();

        return view('dashboard.dosen', compact(
            'dosen',
            'jadwalSaya',
            'totalJadwal',
            'sesiBerlangsung',
            'totalAbsensiHariIni',
            'absensiTerbaru'
        ));
    }

    // Dashboard Mahasiswa
    public function mahasiswa()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa) {
            return view('dashboard.mahasiswa', [
                'mahasiswa' => null,
                'jadwalSaya' => collect(),
                'totalJadwal' => 0,
                'totalMataKuliah' => 0,
                'totalSesi' => 0,
                'totalHadir' => 0,
                'persentaseHadir' => 0,
                'absensiTerbaru' => collect(),
            ]);
        }

        // Jadwal berdasarkan kelas mahasiswa
        $jadwalSaya = JadwalKuliah::with([
            'mataKuliah',
            'dosen',
            'kelas',
        ])
            ->where('kelas_id', $mahasiswa->kelas_id)
            ->orderByRaw("
                FIELD(hari, 'Senin', 'Selasa', 'Rabu',
                'Kamis', 'Jumat', 'Sabtu', 'Minggu')
            ")
            ->orderBy('jam_mulai')
            ->get();

        $totalJadwal = $jadwalSaya->count();

        $totalMataKuliah = $jadwalSaya
            ->pluck('mata_kuliah_id')
            ->unique()
            ->count();

        // Sesi perkuliahan untuk kelas mahasiswa
        $totalSesi = SesiPerkuliahan::whereHas(
            'jadwalKuliah',
            function ($query) use ($mahasiswa) {
                $query->where('kelas_id', $mahasiswa->kelas_id);
            }
        )->count();

        // Total kehadiran mahasiswa
        $totalHadir = Absensi::where(
            'mahasiswa_id', $mahasiswa->id
        )->where('status', 'hadir')->count();

        $persentaseHadir = $totalSesi > 0
            ? round(($totalHadir / $totalSesi) * 100)
            : 0;

        // Riwayat absensi terbaru
        $absensiTerbaru = Absensi::with([
            'sesiPerkuliahan.jadwalKuliah.mataKuliah',
            'sesiPerkuliahan.jadwalKuliah.dosen',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('waktu_absensi')
            ->take(10)
            ->get();

        return view('dashboard.mahasiswa', compact(
            'mahasiswa',
            'jadwalSaya',
            'totalJadwal',
            'totalMataKuliah',
            'totalSesi',
            'totalHadir',
            'persentaseHadir',
            'absensiTerbaru'
        ));
    }
}
