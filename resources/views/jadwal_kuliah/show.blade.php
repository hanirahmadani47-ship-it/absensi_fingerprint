
@extends('layouts.app')

@section('title', 'Detail Jadwal Kuliah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Jadwal Kuliah</h4>
        <p class="text-muted mb-0">Informasi lengkap jadwal perkuliahan.</p>
    </div>

    <a href="{{ route('jadwal_kuliah.index') }}" class="btn btn-light border">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="mb-4">
            <h5 class="fw-bold mb-1">{{ $jadwalKuliah->mataKuliah->nama_mk ?? '-' }}</h5>
            <span class="badge bg-primary">
                {{ $jadwalKuliah->mataKuliah->kode_mk ?? '-' }}
            </span>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Dosen Pengampu</small>
                <strong>{{ $jadwalKuliah->dosen->nama ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Kelas</small>
                <strong>{{ $jadwalKuliah->kelas->nama_kelas ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Program Studi</small>
                <strong>{{ $jadwalKuliah->kelas->program_studi ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Angkatan</small>
                <strong>{{ $jadwalKuliah->kelas->angkatan ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Hari</small>
                <strong>{{ $jadwalKuliah->hari }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Waktu Perkuliahan</small>
                <strong>
                    {{ \Carbon\Carbon::parse($jadwalKuliah->jam_mulai)->format('H:i') }}
                    -
                    {{ \Carbon\Carbon::parse($jadwalKuliah->jam_selesai)->format('H:i') }}
                </strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Ruangan</small>
                <strong>{{ $jadwalKuliah->ruangan ?? '-' }}</strong>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-end">
            <a href="{{ route('jadwal_kuliah.edit', $jadwalKuliah->id) }}"
               class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit Jadwal
            </a>
        </div>
    </div>
</div>
@endsection
