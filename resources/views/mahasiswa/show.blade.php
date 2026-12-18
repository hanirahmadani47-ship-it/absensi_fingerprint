
@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Detail Mahasiswa</h4>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <small class="text-muted">NIM</small>
                <h6>{{ $mahasiswa->nim }}</h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Nama Lengkap</small>
                <h6>{{ $mahasiswa->nama }}</h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Jenis Kelamin</small>
                <h6>
                    {{ $mahasiswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($mahasiswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
                </h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Program Studi</small>
                <h6>{{ $mahasiswa->program_studi }}</h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Angkatan</small>
                <h6>{{ $mahasiswa->angkatan }}</h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Kelas</small>
                <h6>{{ $mahasiswa->kelas->nama_kelas ?? '-' }}</h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Email</small>
                <h6>{{ $mahasiswa->email ?? '-' }}</h6>
            </div>

            <div class="col-md-6 mb-3">
                <small class="text-muted">Nomor HP</small>
                <h6>{{ $mahasiswa->no_hp ?? '-' }}</h6>
            </div>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Data Fingerprint</h5>

        @if($mahasiswa->fingerprints->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>ID Fingerprint</th>
                            <th>Status</th>
                            <th>Tanggal Registrasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa->fingerprints as $fingerprint)
                            <tr>
                                <td>{{ $fingerprint->fingerprint_id }}</td>
                                <td>
                                    {{ $fingerprint->is_active ? 'Aktif' : 'Nonaktif' }}
                                </td>
                                <td>{{ $fingerprint->registered_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Belum ada data fingerprint yang terdaftar.</p>
        @endif
    </div>
</div>
@endsection
