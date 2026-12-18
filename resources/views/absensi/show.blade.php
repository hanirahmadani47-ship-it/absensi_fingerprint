
@extends('layouts.app')

@section('title', 'Detail Absensi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Absensi</h4>
            <p class="text-muted mb-0">Informasi kehadiran mahasiswa.</p>
        </div>

        <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Informasi Mahasiswa</h5>

                    <div class="mb-3">
                        <small class="text-muted">NIM</small>
                        <div class="fw-semibold">
                            {{ $absensi->mahasiswa->nim ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Nama Mahasiswa</small>
                        <div class="fw-semibold">
                            {{ $absensi->mahasiswa->nama ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Program Studi</small>
                        <div class="fw-semibold">
                            {{ $absensi->mahasiswa->program_studi ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Kelas</small>
                        <div class="fw-semibold">
                            {{ $absensi->mahasiswa->kelas->nama_kelas ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Informasi Perkuliahan</h5>

                    <div class="mb-3">
                        <small class="text-muted">Mata Kuliah</small>
                        <div class="fw-semibold">
                            {{ $absensi->sesiPerkuliahan->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Dosen</small>
                        <div class="fw-semibold">
                            {{ $absensi->sesiPerkuliahan->jadwalKuliah->dosen->nama ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Kelas</small>
                        <div class="fw-semibold">
                            {{ $absensi->sesiPerkuliahan->jadwalKuliah->kelas->nama_kelas ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Pertemuan</small>
                        <div class="fw-semibold">
                            Pertemuan {{ $absensi->sesiPerkuliahan->pertemuan_ke ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Tanggal Perkuliahan</small>
                        <div class="fw-semibold">
                            {{ $absensi->sesiPerkuliahan->tanggal ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Data Kehadiran</h5>

                    <div class="mb-3">
                        <small class="text-muted">Status Kehadiran</small>
                        <div class="fw-semibold">
                            {{ ucfirst($absensi->status) }}
                        </div>
                    </div>

                    <form action="{{ route('absensi.update', $absensi->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Waktu Absensi
                            </label>
                            <input type="datetime-local"
                                   name="waktu_absensi"
                                   class="form-control"
                                   value="{{ old('waktu_absensi', $absensi->waktu_absensi ? \Carbon\Carbon::parse($absensi->waktu_absensi)->format('Y-m-d\TH:i') : '') }}">
                            @error('waktu_absensi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Keterangan
                            </label>
                            <textarea name="keterangan"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan keterangan jika diperlukan">{{ old('keterangan', $absensi->keterangan) }}</textarea>
                            @error('keterangan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>

                    <hr>

                    <form action="{{ route('absensi.destroy', $absensi->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus data absensi ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Hapus Data Absensi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
