
@extends('layouts.app')

@section('title', 'Jadwal Kuliah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Jadwal Kuliah</h4>
        <p class="text-muted mb-0">Kelola jadwal perkuliahan mahasiswa.</p>
    </div>
    <a href="{{ route('jadwal_kuliah.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Jadwal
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
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalKuliah as $item)
                    <tr>
                        <td>{{ $jadwalKuliah->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $item->mataKuliah->nama_mk ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $item->mataKuliah->kode_mk ?? '-' }}</small>
                        </td>
                        <td>{{ $item->dosen->nama ?? '-' }}</td>
                        <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->hari }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                            - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                        </td>
                        <td>{{ $item->ruangan ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('jadwal_kuliah.show', $item->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('jadwal_kuliah.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('jadwal_kuliah.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data jadwal kuliah.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $jadwalKuliah->links() }}
        </div>
    </div>
</div>
@endsection
