
@extends('layouts.app')

@section('title', 'Detail Sesi Perkuliahan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Sesi Perkuliahan</h4>
            <p class="text-muted mb-0">Informasi sesi dan data kehadiran mahasiswa.</p>
        </div>
        <a href="{{ route('sesi-perkuliahan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Informasi Perkuliahan</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Mata Kuliah</small>
                    <div class="fw-semibold">
                        {{ $sesiPerkuliahan->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Dosen</small>
                    <div class="fw-semibold">
                        {{ $sesiPerkuliahan->jadwalKuliah->dosen->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Kelas</small>
                    <div class="fw-semibold">
                        {{ $sesiPerkuliahan->jadwalKuliah->kelas->nama_kelas ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Pertemuan</small>
                    <div class="fw-semibold">
                        Pertemuan {{ $sesiPerkuliahan->pertemuan_ke }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($sesiPerkuliahan->tanggal)->format('d-m-Y') }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Perangkat Fingerprint</small>
                    <div class="fw-semibold">
                        {{ $sesiPerkuliahan->perangkat->nama_perangkat ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Jam Mulai</small>
                    <div class="fw-semibold">{{ $sesiPerkuliahan->jam_mulai }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Jam Selesai</small>
                    <div class="fw-semibold">{{ $sesiPerkuliahan->jam_selesai }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Status Sesi</small>
                    <div>
                        @if($sesiPerkuliahan->status == 'berlangsung')
                            <span class="badge bg-success">Berlangsung</span>
                        @elseif($sesiPerkuliahan->status == 'selesai')
                            <span class="badge bg-secondary">Selesai</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Dimulai</span>
                        @endif
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex gap-2">
                @if($sesiPerkuliahan->status == 'belum_dibuka')
                    <form action="{{ route('sesi-perkuliahan.buka', $sesiPerkuliahan->id) }}"
                          method="POST"
                          onsubmit="return confirm('Buka sesi absensi sekarang?')">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-play me-1"></i> Buka Absensi
                        </button>
                    </form>
                @elseif($sesiPerkuliahan->status == 'berlangsung')
                    <form action="{{ route('sesi-perkuliahan.tutup', $sesiPerkuliahan->id) }}"
                          method="POST"
                          onsubmit="return confirm('Tutup sesi absensi sekarang?')">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-stop me-1"></i> Tutup Absensi
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Data Kehadiran Mahasiswa</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Waktu Absensi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sesiPerkuliahan->absensi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->mahasiswa->nim ?? '-' }}</td>
                                <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                                <td>{{ $item->waktu_absensi ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada mahasiswa yang melakukan absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
