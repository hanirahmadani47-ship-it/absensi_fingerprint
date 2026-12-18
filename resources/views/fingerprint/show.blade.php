
@extends('layouts.app')

@section('title', 'Detail Fingerprint')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Fingerprint</h4>
        <p class="text-muted mb-0">Informasi sidik jari mahasiswa.</p>
    </div>
    <a href="{{ route('fingerprint.index') }}" class="btn btn-light border">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="bg-primary bg-opacity-10 rounded p-3">
                <i class="fas fa-fingerprint fa-2x text-primary"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">
                    {{ $fingerprint->mahasiswa->nama ?? '-' }}
                </h5>
                <span class="text-muted">
                    {{ $fingerprint->mahasiswa->nim ?? '-' }}
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">ID Fingerprint</small>
                <strong>{{ $fingerprint->fingerprint_id }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Program Studi</small>
                <strong>{{ $fingerprint->mahasiswa->program_studi ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Kelas</small>
                <strong>{{ $fingerprint->mahasiswa->kelas->nama_kelas ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Tanggal Registrasi</small>
                <strong>
                    {{ $fingerprint->registered_at ? $fingerprint->registered_at->format('d/m/Y H:i') : '-' }}
                </strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Status</small>
                @if($fingerprint->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-end">
            <a href="{{ route('fingerprint.edit', $fingerprint->id) }}"
               class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit Fingerprint
            </a>
        </div>
    </div>
</div>
@endsection
