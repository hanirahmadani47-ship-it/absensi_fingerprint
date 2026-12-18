
@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kelas</h4>
        <p class="text-muted mb-0">Kelola data kelas mahasiswa.</p>
    </div>

    <a href="{{ route('kelas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Kelas
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Jumlah Mahasiswa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kelas as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($kelas->currentPage() - 1) * $kelas->perPage() }}</td>
                            <td class="fw-semibold">{{ $item->nama_kelas }}</td>
                            <td>{{ $item->program_studi }}</td>
                            <td>{{ $item->angkatan }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $item->mahasiswa_count }} Mahasiswa
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('kelas.show', $item->id) }}"
                                        class="btn btn-sm btn-info text-white">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('kelas.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('kelas.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $kelas->links() }}
    </div>
</div>
@endsection
