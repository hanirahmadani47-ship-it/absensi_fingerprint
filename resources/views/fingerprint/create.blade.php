
@extends('layouts.app')

@section('title', 'Tambah Fingerprint')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Fingerprint</h4>
    <p class="text-muted mb-0">Hubungkan ID fingerprint dengan mahasiswa.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('fingerprint.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Mahasiswa</label>
                <select name="mahasiswa_id" class="form-select" required>
                    <option value="">Pilih Mahasiswa</option>
                    @foreach($mahasiswa as $item)
                        <option value="{{ $item->id }}"
                            {{ old('mahasiswa_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nim }} - {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
                @error('mahasiswa_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Fingerprint</label>
                <input type="number" name="fingerprint_id" class="form-control"
                       value="{{ old('fingerprint_id') }}"
                       min="1" placeholder="Contoh: 1" required>
                <small class="text-muted">
                    Masukkan ID template sidik jari yang tersimpan pada sensor.
                </small>
                @error('fingerprint_id')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="is_active" class="form-select" required>
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('is_active')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('fingerprint.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Fingerprint
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
