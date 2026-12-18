
@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Mahasiswa</h4>
        <p class="text-secondary mb-0">
            Selamat datang di Sistem Absensi Perkuliahan Fingerprint.
        </p>
    </div>

    @if(!$mahasiswa)

        <div class="alert alert-warning border-0 shadow-sm">
            <h5 class="fw-bold">Akun Belum Terhubung</h5>
            <p class="mb-0">
                Akun mahasiswa kamu belum terhubung dengan data mahasiswa.
                Silakan hubungi Admin untuk menghubungkan akun.
            </p>
        </div>

    @else

        {{-- PROFIL MAHASISWA --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10
                                text-primary d-flex align-items-center
                                justify-content-center"
                         style="width:65px;height:65px;">
                        <i class="bi bi-person-fill fs-2"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">
                            {{ $mahasiswa->nama }}
                        </h5>
                        <p class="text-secondary mb-1">
                            NIM: {{ $mahasiswa->nim }}
                        </p>
                        <span class="badge bg-primary">
                            {{ $mahasiswa->kelas->nama_kelas ?? 'Belum ada kelas' }}
                        </span>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-secondary">Program Studi</small>
                        <div class="fw-semibold">
                            {{ $mahasiswa->program_studi ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-secondary">Angkatan</small>
                        <div class="fw-semibold">
                            {{ $mahasiswa->angkatan ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">
                            Jadwal Kuliah
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ $totalJadwal }}
                        </h3>
                        <small class="text-secondary">Total jadwal kelas</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">
                            Mata Kuliah
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ $totalMataKuliah }}
                        </h3>
                        <small class="text-secondary">Mata kuliah terjadwal</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">
                            Total Kehadiran
                        </div>
                        <h3 class="fw-bold mb-0 text-success">
                            {{ $totalHadir }}
                        </h3>
                        <small class="text-secondary">Kehadiran tercatat</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">
                            Persentase Hadir
                        </div>
                        <h3 class="fw-bold mb-0 text-primary">
                            {{ $persentaseHadir }}%
                        </h3>
                        <small class="text-secondary">
                            Dari {{ $totalSesi }} sesi kelas
                        </small>
                    </div>
                </div>
            </div>

        </div>

        {{-- JADWAL KULIAH --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Jadwal Kuliah Saya</h5>
            </div>

            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Hari</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Jam</th>
                                <th>Ruangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($jadwalSaya as $index => $jadwal)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $jadwal->hari }}</td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $jadwal->mataKuliah->nama_mk ?? '-' }}
                                        </div>
                                        <small class="text-secondary">
                                            {{ $jadwal->mataKuliah->kode_mk ?? '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        {{ $jadwal->dosen->nama ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $jadwal->jam_mulai }} -
                                        {{ $jadwal->jam_selesai }}
                                    </td>
                                    <td>{{ $jadwal->ruangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        Belum ada jadwal kuliah untuk kelas kamu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RIWAYAT ABSENSI --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Riwayat Absensi Terbaru</h5>
            </div>

            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Waktu Absensi</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($absensiTerbaru as $index => $absensi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $absensi->sesiPerkuliahan->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $absensi->sesiPerkuliahan->jadwalKuliah->dosen->nama ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $absensi->waktu_absensi
                                            ? $absensi->waktu_absensi->format('d-m-Y H:i')
                                            : '-' }}
                                    </td>
                                    <td>
                                        @if($absensi->status == 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($absensi->status == 'izin')
                                            <span class="badge bg-warning text-dark">Izin</span>
                                        @elseif($absensi->status == 'sakit')
                                            <span class="badge bg-info text-dark">Sakit</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($absensi->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        Belum ada riwayat absensi.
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
