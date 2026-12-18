
@extends('layouts.app')

@section('title', 'Tambah Sesi Perkuliahan')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Sesi Perkuliahan</h4>
        <p class="text-muted mb-0">Buat sesi absensi untuk jadwal kuliah tertentu.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('sesi-perkuliahan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jadwal Kuliah</label>
                    <select name="jadwal_kuliah_id" class="form-select" required>
                        <option value="">-- Pilih Jadwal Kuliah --</option>
                        @foreach($jadwalKuliah as $jadwal)
                            <option value="{{ $jadwal->id }}"
                                {{ old('jadwal_kuliah_id') == $jadwal->id ? 'selected' : '' }}>
                                {{ $jadwal->mataKuliah->nama_mk ?? '-' }}
                                - {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                - {{ $jadwal->dosen->nama ?? '-' }}
                                ({{ $jadwal->hari }})
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_kuliah_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Perangkat Fingerprint</label>
                    <select name="perangkat_id" class="form-select" required>
                        <option value="">-- Pilih Perangkat --</option>
                        @foreach($perangkat as $item)
                            <option value="{{ $item->id }}"
                                {{ old('perangkat_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_perangkat }} - {{ $item->nama_perangkat }}
                            </option>
                        @endforeach
                    </select>
                    @error('perangkat_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pertemuan Ke-</label>
                    <input type="number" name="pertemuan_ke"
                           class="form-control" min="1" max="20"
                           value="{{ old('pertemuan_ke') }}" required>
                    @error('pertemuan_ke')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Perkuliahan</label>
                    <input type="date" name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal') }}" required>
                    @error('tanggal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Mulai</label>
                        <input type="time" name="jam_mulai"
                               class="form-control"
                               value="{{ old('jam_mulai') }}" required>
                        @error('jam_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Selesai</label>
                        <input type="time" name="jam_selesai"
                               class="form-control"
                               value="{{ old('jam_selesai') }}" required>
                        @error('jam_selesai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Sesi
                    </button>
                    <a href="{{ route('sesi-perkuliahan.index') }}"
                       class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
