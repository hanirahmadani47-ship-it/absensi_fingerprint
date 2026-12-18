
@extends('layouts.app')

@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Detail Mata Kuliah</h4>
                <p class="text-muted mb-0">Informasi lengkap mata kuliah.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('mata_kuliah.edit', $mataKuliah) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('mata_kuliah.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Kode Mata Kuliah</small>
                    <h5 class="fw-bold mb-0">{{ $mataKuliah->kode_mk }}</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Nama Mata Kuliah</small>
                    <h5 class="fw-bold mb-0">{{ $mataKuliah->nama_mk }}</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Jumlah SKS</small>
                    <h5 class="fw-bold mb-0">{{ $mataKuliah->sks }} SKS</h5>
                </div>
            </div>

            <div class="col-12">
                <div class="p-3 rounded bg-light">
                    <small class="text-muted">Deskripsi</small>
                    <p class="mb-0 mt-1">
                        {{ $mataKuliah->deskripsi ?: 'Belum ada deskripsi.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-1">Jadwal Perkuliahan</h5>
        <p class="text-muted mb-3">Daftar jadwal yang menggunakan mata kuliah ini.</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Dosen</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mataKuliah->jadwalKuliah as $index => $jadwal)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $jadwal->hari }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            </td>
                            <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $jadwal->dosen->nama ?? '-' }}</td>
                            <td>{{ $jadwal->ruangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada jadwal untuk mata kuliah ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
