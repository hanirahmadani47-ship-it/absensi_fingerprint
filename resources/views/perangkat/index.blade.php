
@extends('layouts.app')

@section('title', 'Data Perangkat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Perangkat</h4>
        <p class="text-muted mb-0">Kelola perangkat fingerprint ESP32.</p>
    </div>
    <a href="{{ route('perangkat.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Perangkat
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
                        <th>Kode Perangkat</th>
                        <th>Nama Perangkat</th>
                        <th>Lokasi</th>
                        <th>IP Address</th>
                        <th>Status</th>
                        <th>Terakhir Terhubung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perangkat as $item)
                    <tr>
                        <td>{{ $perangkat->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $item->kode_perangkat }}</strong></td>
                        <td>{{ $item->nama_perangkat }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->ip_address ?? '-' }}</td>
                        <td>
                            @if($item->status == 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            {{ $item->last_seen ? $item->last_seen->format('d/m/Y H:i') : 'Belum terhubung' }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('perangkat.show', $item->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('perangkat.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('perangkat.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus perangkat ini?')">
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
                            Belum ada data perangkat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $perangkat->links() }}
    </div>
</div>
@endsection
