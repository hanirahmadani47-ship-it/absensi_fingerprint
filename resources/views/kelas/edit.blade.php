
@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Edit Data Kelas</h4>
            <p class="text-muted mb-0">
                Perbarui informasi kelas mahasiswa.
            </p>
        </div>

        <form action="{{ route('kelas.update', $kelas) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Kelas</label>
                    <input
                        type="text"
                        name="nama_kelas"
                        class="form-control @error('nama_kelas') is-invalid @enderror"
                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                        placeholder="Contoh: TI-A"
                        required
                    >
                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Program Studi</label>
                    <input
                        type="text"
                        name="program_studi"
                        class="form-control @error('program_studi') is-invalid @enderror"
                        value="{{ old('program_studi', $kelas->program_studi) }}"
                        placeholder="Contoh: Teknik Komputer"
                        required
                    >
                    @error('program_studi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Angkatan</label>
                    <input
                        type="number"
                        name="angkatan"
                        class="form-control @error('angkatan') is-invalid @enderror"
                        value="{{ old('angkatan', $kelas->angkatan) }}"
                        min="2000"
                        max="2100"
                        required
                    >
                    @error('angkatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
