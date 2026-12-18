
@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Tambah Data Kelas</h4>

        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control"
                    value="{{ old('nama_kelas') }}"
                    placeholder="Contoh: TI-A" required>
                @error('nama_kelas')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="program_studi" class="form-control"
                    value="{{ old('program_studi') }}"
                    placeholder="Contoh: Teknik Komputer" required>
                @error('program_studi')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Angkatan</label>
                <input type="number" name="angkatan" class="form-control"
                    value="{{ old('angkatan') }}"
                    placeholder="Contoh: 2024" required>
                @error('angkatan')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>

                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
