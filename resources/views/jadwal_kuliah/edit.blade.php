
@extends('layouts.app')

@section('title', 'Edit Jadwal Kuliah')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Jadwal Kuliah</h4>
    <p class="text-muted mb-0">Perbarui informasi jadwal perkuliahan.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('jadwal_kuliah.update', $jadwalKuliah->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Mata Kuliah</label>
                    <select name="mata_kuliah_id" class="form-select" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($mataKuliah as $item)
                            <option value="{{ $item->id }}"
                                {{ old('mata_kuliah_id', $jadwalKuliah->mata_kuliah_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_mk }} - {{ $item->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                    @error('mata_kuliah_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Dosen</label>
                    <select name="dosen_id" class="form-select" required>
                        <option value="">Pilih Dosen</option>
                        @foreach($dosen as $item)
                            <option value="{{ $item->id }}"
                                {{ old('dosen_id', $jadwalKuliah->dosen_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kelas_id', $jadwalKuliah->kelas_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }} - {{ $item->program_studi }} ({{ $item->angkatan }})
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Hari</label>
                    <select name="hari" class="form-select" required>
                        <option value="">Pilih Hari</option>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                            <option value="{{ $hari }}"
                                {{ old('hari', $jadwalKuliah->hari) == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                    @error('hari')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control"
                           value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwalKuliah->jam_mulai)->format('H:i')) }}"
                           required>
                    @error('jam_mulai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control"
                           value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwalKuliah->jam_selesai)->format('H:i')) }}"
                           required>
                    @error('jam_selesai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Ruangan</label>
                    <input type="text" name="ruangan" class="form-control"
                           placeholder="Contoh: Lab Komputer 1"
                           value="{{ old('ruangan', $jadwalKuliah->ruangan) }}">
                    @error('ruangan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('jadwal_kuliah.index') }}" class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
