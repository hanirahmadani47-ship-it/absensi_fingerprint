
@extends('layouts.app')

@section('title', 'Sesi Perkuliahan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Sesi Perkuliahan</h4>
            <p class="text-muted mb-0">Kelola sesi absensi setiap pertemuan kuliah.</p>
        </div>
        <a href="{{ route('sesi-perkuliahan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Sesi
        </a>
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
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Kelas</th>
                            <th>Pertemuan</th>
                            <th>Tanggal</th>
                            <th>Perangkat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sesi as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($sesi->currentPage() - 1) * $sesi->perPage() }}</td>
                                <td>{{ $item->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                                <td>{{ $item->jadwalKuliah->dosen->nama ?? '-' }}</td>
                                <td>{{ $item->jadwalKuliah->kelas->nama_kelas ?? '-' }}</td>
                                <td>Pertemuan {{ $item->pertemuan_ke }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $item->perangkat->nama_perangkat ?? '-' }}</td>
                                <td>
                                    @if($item->status == 'berlangsung')
                                        <span class="badge bg-success">Berlangsung</span>
                                    @elseif($item->status == 'selesai')
                                        <span class="badge bg-secondary">Selesai</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dibuka</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('sesi-perkuliahan.show', $item->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada sesi perkuliahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $sesi->links() }}
        </div>
    </div>
</div>
@endsection
