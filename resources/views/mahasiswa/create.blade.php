
@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<div class="mb-4">
    <a href="{{ route('mahasiswa.index') }}" class="text-decoration-none text-muted small">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Data Mahasiswa
    </a>
    <h4 class="page-title mt-3 mb-1">Tambah Mahasiswa</h4>
    <p class="text-muted small">Masukkan informasi mahasiswa baru.</p>
</div>

<div class="card">
    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">NIM</label>
                    <input type="text" name="nim" class="form-control"
                        value="{{ old('nim') }}" placeholder="Masukkan NIM" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control"
                        value="{{ old('nama') }}" placeholder="Masukkan nama" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Program Studi</label>
                    <input type="text" name="program_studi" class="form-control"
                        value="{{ old('program_studi') }}" placeholder="Contoh: Teknik Komputer" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Angkatan</label>
                    <input type="number" name="angkatan" class="form-control"
                        value="{{ old('angkatan') }}" placeholder="Contoh: 2024" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kelas</label>
                    <select name="kelas_id" class="form-select">
                        <option value="">Pilih kelas (opsional)</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email') }}" placeholder="nama@email.com">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nomor HP</label>
                    <input type="text" name="no_hp" class="form-control"
                        value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-light border">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Mahasiswa
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
