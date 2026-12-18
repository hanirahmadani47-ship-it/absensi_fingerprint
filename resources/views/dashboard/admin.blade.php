
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <p class="text-secondary mb-0">
            Selamat datang di Sistem Absensi Perkuliahan Fingerprint.
        </p>
    </div>

    <div class="row g-3">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('mahasiswa.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3">
                    <h6 class="text-secondary">Data Mahasiswa</h6>
                    <h5 class="fw-bold text-dark">Kelola Mahasiswa</h5>
                    <span class="text-primary">Lihat data →</span>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('dosen.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3">
                    <h6 class="text-secondary">Data Dosen</h6>
                    <h5 class="fw-bold text-dark">Kelola Dosen</h5>
                    <span class="text-primary">Lihat data →</span>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('mata_kuliah.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3">
                    <h6 class="text-secondary">Mata Kuliah</h6>
                    <h5 class="fw-bold text-dark">Kelola Mata Kuliah</h5>
                    <span class="text-primary">Lihat data →</span>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('jadwal_kuliah.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3">
                    <h6 class="text-secondary">Jadwal Kuliah</h6>
                    <h5 class="fw-bold text-dark">Kelola Jadwal</h5>
                    <span class="text-primary">Lihat data →</span>
                </div>
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4 p-4">
        <h5 class="fw-bold">Hak Akses Admin</h5>
        <p class="text-secondary mb-0">
            Admin memiliki akses untuk mengelola data mahasiswa, dosen,
            kelas, mata kuliah, jadwal kuliah, perangkat fingerprint,
            data fingerprint, sesi perkuliahan, dan data absensi.
        </p>
    </div>
</div>
@endsection
