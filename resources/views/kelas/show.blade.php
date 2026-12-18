
@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Detail Kelas</h4>
                <p class="text-muted mb-0">Informasi lengkap kelas mahasiswa.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>

                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Nama Kelas</small>
                    <h5 class="fw-bold mb-0">{{ $kelas->nama_kelas }}</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Program Studi</small>
                    <h5 class="fw-bold mb-0">{{ $kelas->program_studi }}</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Angkatan</small>
                    <h5 class="fw-bold mb-0">{{ $kelas->angkatan }}</h5>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <span class="badge bg-primary">
                Total Mahasiswa: {{ $kelas->mahasiswa->count() }}
            </span>
        </div>

    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Mahasiswa</h5>
                <p class="text-muted mb-0">Mahasiswa yang terdaftar pada kelas ini.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kelas->mahasiswa as $index => $mahasiswa)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $mahasiswa->nim }}</td>
                            <td class="fw-semibold">{{ $mahasiswa->nama }}</td>
                            <td>{{ $mahasiswa->program_studi }}</td>
                            <td>{{ $mahasiswa->angkatan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                Belum ada mahasiswa yang terdaftar di kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
