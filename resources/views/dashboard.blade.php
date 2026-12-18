
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="page-title mb-1">Dashboard</h4>
        <p class="text-muted small mb-0">
            Selamat datang di Sistem Absensi Fingerprint.
        </p>
    </div>

    <span class="badge bg-primary-subtle text-primary px-3 py-2">
        <i class="fa-regular fa-calendar me-1"></i>
        {{ now()->translatedFormat('d F Y') }}
    </span>
</div>

<div class="row g-3 mb-4">

    @php
        $stats = [
            ['Mahasiswa', $totalMahasiswa, 'fa-user-graduate', '#eaf0fc', '#3157A4'],
            ['Dosen', $totalDosen, 'fa-chalkboard-user', '#e8f7f0', '#269768'],
            ['Kelas', $totalKelas, 'fa-users', '#fff3e5', '#e99a35'],
            ['Mata Kuliah', $totalMataKuliah, 'fa-book', '#f2eafe', '#9162c5'],
            ['Jadwal Kuliah', $totalJadwal, 'fa-calendar-days', '#e5f5fa', '#2597b5'],
            ['Perangkat', $totalPerangkat, 'fa-microchip', '#fdecef', '#d65c78'],
        ];
    @endphp

    @foreach ($stats as $stat)
        <div class="col-md-6 col-xl-4">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">{{ $stat[0] }}</p>
                        <h3 class="fw-bold mb-0">{{ $stat[1] }}</h3>
                    </div>
                    <div class="stat-icon"
                         style="background: {{ $stat[3] }}; color: {{ $stat[4] }};">
                        <i class="fa-solid {{ $stat[2] }}"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-door-open"></i>
                </div>
                <div>
                    <p class="text-muted small mb-1">Sesi Sedang Berlangsung</p>
                    <h3 class="fw-bold mb-0">{{ $sesiBerlangsung }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <div>
                    <p class="text-muted small mb-1">Absensi Hari Ini</p>
                    <h3 class="fw-bold mb-0">{{ $totalAbsensiHariIni }}</h3>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Aktivitas Absensi Terbaru</h5>
                <p class="text-muted small mb-0">
                    Riwayat absensi mahasiswa yang terakhir tercatat.
                </p>
            </div>

            <a href="{{ route('absensi.index') }}"
               class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Waktu Absensi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($absensiTerbaru as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $item->mahasiswa->nama ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $item->mahasiswa->nim ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->sesiPerkuliahan->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                            </td>

                            <td>
                                {{ $item->waktu_absensi
                                    ? $item->waktu_absensi->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                @php
                                    $warna = [
                                        'hadir' => 'success',
                                        'terlambat' => 'warning',
                                        'izin' => 'info',
                                        'sakit' => 'primary',
                                        'alpha' => 'danger',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $warna[$item->status] ?? 'secondary' }}-subtle text-{{ $warna[$item->status] ?? 'secondary' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada aktivitas absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
