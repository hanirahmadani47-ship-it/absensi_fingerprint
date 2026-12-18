
@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Perangkat</h4>
    <p class="text-muted mb-0">Tambahkan perangkat fingerprint baru.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('perangkat.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kode Perangkat</label>
                    <input type="text" name="kode_perangkat" class="form-control"
                           value="{{ old('kode_perangkat') }}"
                           placeholder="Contoh: FP-001" required>
                    @error('kode_perangkat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Perangkat</label>
                    <input type="text" name="nama_perangkat" class="form-control"
                           value="{{ old('nama_perangkat') }}"
                           placeholder="Contoh: Fingerprint Lab Komputer" required>
                    @error('nama_perangkat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control"
                           value="{{ old('lokasi') }}"
                           placeholder="Contoh: Lab Komputer 1" required>
                    @error('lokasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">IP Address</label>
                    <input type="text" name="ip_address" class="form-control"
                           value="{{ old('ip_address') }}"
                           placeholder="Contoh: 192.168.1.10">
                    @error('ip_address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status Perangkat</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('perangkat.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Perangkat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
