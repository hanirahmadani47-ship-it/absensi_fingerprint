
@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Edit Mata Kuliah</h4>
        <p class="text-muted mb-4">Perbarui informasi mata kuliah.</p>

        <form action="{{ route('mata_kuliah.update', $mataKuliah) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk"
                           class="form-control @error('kode_mk') is-invalid @enderror"
                           value="{{ old('kode_mk', $mataKuliah->kode_mk) }}" required>
                    @error('kode_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk"
                           class="form-control @error('nama_mk') is-invalid @enderror"
                           value="{{ old('nama_mk', $mataKuliah->nama_mk) }}" required>
                    @error('nama_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah SKS</label>
                    <input type="number" name="sks"
                           class="form-control @error('sks') is-invalid @enderror"
                           value="{{ old('sks', $mataKuliah->sks) }}" min="1" max="10" required>
                    @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $mataKuliah->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('mata_kuliah.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
