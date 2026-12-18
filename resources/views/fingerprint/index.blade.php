
@extends('layouts.app')

@section('title', 'Data Fingerprint')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Fingerprint</h4>
        <p class="text-muted mb-0">Kelola data sidik jari mahasiswa.</p>
    </div>
    <a href="{{ route('fingerprint.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Fingerprint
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
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>ID Fingerprint</th>
                        <th>Tanggal Registrasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fingerprint as $item)
                    <tr>
                        <td>{{ $fingerprint->firstItem() + $loop->index }}</td>
                        <td>{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                        <td><strong>{{ $item->fingerprint_id }}</strong></td>
                        <td>
                            {{ $item->registered_at ? $item->registered_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td>
                            @if($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('fingerprint.show', $item->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('fingerprint.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('fingerprint.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data fingerprint ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data fingerprint.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $fingerprint->links() }}
    </div>
</div>
@endsection
