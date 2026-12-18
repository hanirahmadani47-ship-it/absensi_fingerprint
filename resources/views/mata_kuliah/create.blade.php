
@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Tambah Mata Kuliah</h4>
        <p class="text-muted mb-4">Masukkan informasi mata kuliah baru.</p>

        <form action="{{ route('mata_kuliah.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk"
                           class="form-control @error('kode_mk') is-invalid @enderror"
                           value="{{ old('kode_mk') }}" placeholder="Contoh: TK101" required>
                    @error('kode_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk"
                           class="form-control @error('nama_mk') is-invalid @enderror"
                           value="{{ old('nama_mk') }}" placeholder="Contoh: Pemrograman Web" required>
                    @error('nama_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah SKS</label>
                    <input type="number" name="sks"
                           class="form-control @error('sks') is-invalid @enderror"
                           value="{{ old('sks') }}" min="1" max="10" placeholder="Contoh: 3" required>
                    @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Deskripsi mata kuliah (opsional)">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan
            </button>
            <a href="{{ route('mata_kuliah.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
