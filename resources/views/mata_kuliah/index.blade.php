
@extends('layouts.app')

@section('title', 'Data Mata Kuliah')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Mata Kuliah</h4>
                <p class="text-muted mb-0">Kelola data mata kuliah perkuliahan.</p>
            </div>

            <a href="{{ route('mata_kuliah.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Mata Kuliah
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mataKuliah as $index => $item)
                        <tr>
                            <td>{{ $mataKuliah->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $item->kode_mk }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $item->nama_mk }}</td>
                            <td>{{ $item->sks }} SKS</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('mata_kuliah.show', $item->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('mata_kuliah.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('mata_kuliah.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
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
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data mata kuliah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $mataKuliah->links() }}
        </div>

    </div>
</div>
@endsection
