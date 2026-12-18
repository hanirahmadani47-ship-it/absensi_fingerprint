
@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Data Absensi</h4>
        <p class="text-muted mb-0">
            Kelola dan pantau kehadiran mahasiswa setiap pertemuan kuliah.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Pertemuan</th>
                            <th>Waktu Absensi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($absensi as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($absensi->currentPage() - 1) * $absensi->perPage() }}
                                </td>
                                <td>{{ $item->mahasiswa->nim ?? '-' }}</td>
                                <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                                <td>
                                    {{ $item->sesiPerkuliahan->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                                </td>
                                <td>
                                    Pertemuan {{ $item->sesiPerkuliahan->pertemuan_ke ?? '-' }}
                                </td>
                                <td>{{ $item->waktu_absensi ?? '-' }}</td>
                                <td>
                                    @if($item->status == 'hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($item->status == 'terlambat')
                                        <span class="badge bg-warning text-dark">Terlambat</span>
                                    @elseif($item->status == 'izin')
                                        <span class="badge bg-info text-dark">Izin</span>
                                    @elseif($item->status == 'sakit')
                                        <span class="badge bg-primary">Sakit</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('absensi.show', $item->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data absensi mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $absensi->links() }}
        </div>
    </div>
</div>
@endsection
