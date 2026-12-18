
@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Dosen</h4>
        <p class="text-secondary mb-0">
            Selamat datang, {{ auth()->user()->name }}.
        </p>
    </div>

    @if(!$dosen)
        <div class="alert alert-warning">
            <h5 class="fw-bold">Akun Belum Terhubung</h5>
            <p class="mb-0">
                Akun Anda belum dihubungkan dengan data Dosen.
                Silakan hubungi Admin untuk menghubungkan akun dengan data identitas Dosen.
            </p>
        </div>
    @else

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-1">{{ $dosen->nama }}</h5>
                <p class="text-secondary mb-0">
                    NIDN: {{ $dosen->nidn }}
                    <span class="mx-2">|</span>
                    Program Studi: {{ $dosen->program_studi }}
                </p>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            Total Jadwal Mengajar
                        </div>
                        <h3 class="fw-bold text-primary mb-0">
                            {{ $totalJadwal }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            Sesi Berlangsung
                        </div>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $sesiBerlangsung }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            Absensi Hari Ini
                        </div>
                        <h3 class="fw-bold text-warning mb-0">
                            {{ $totalAbsensiHariIni }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- JADWAL MENGAJAR --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Jadwal Mengajar Saya</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Mata Kuliah</th>
                                <th>Kelas</th>
                                <th>Hari</th>
                                <th>Waktu</th>
                                <th>Ruangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($jadwalSaya as $jadwal)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $jadwal->mataKuliah->nama_mk ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                    </td>
                                    <td>{{ $jadwal->hari }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                        -
                                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                    </td>
                                    <td>{{ $jadwal->ruangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        Belum ada jadwal mengajar yang terhubung dengan akun Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ABSENSI TERBARU --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Absensi Terbaru</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th>Kelas</th>
                                <th>Waktu Absensi</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($absensiTerbaru as $absensi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $absensi->mahasiswa->nama ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $absensi->sesiPerkuliahan->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $absensi->sesiPerkuliahan->jadwalKuliah->kelas->nama_kelas ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $absensi->waktu_absensi?->format('d/m/Y H:i') ?? '-' }}
                                    </td>
                                    <td>
                                        @if($absensi->status === 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($absensi->status === 'terlambat')
                                            <span class="badge bg-warning text-dark">Terlambat</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($absensi->status ?? '-') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        Belum ada data absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    @endif

</div>
@endsection
