
@extends('layouts.app')

@section('title', 'Pengambilan Mata Kuliah')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengambilan Mata Kuliah</h4>
        <p class="text-secondary mb-0">
            Pilih mata kuliah yang ingin kamu ambil dan kirim pengajuan kepada dosen.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="text-secondary small">Mahasiswa</div>
                    <h5 class="fw-bold mb-1">{{ $mahasiswa->nama }}</h5>
                    <div class="text-secondary">
                        NIM: {{ $mahasiswa->nim }}
                    </div>
                </div>

                <div class="col-md-3 mt-3 mt-md-0">
                    <div class="text-secondary small">Tahun Akademik</div>
                    <div class="fw-semibold">{{ $tahunAkademik }}</div>
                </div>

                <div class="col-md-3 mt-3 mt-md-0">
                    <div class="text-secondary small">Semester</div>
                    <div class="fw-semibold">{{ $semester }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- DAFTAR MATA KULIAH --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1">Daftar Mata Kuliah Tersedia</h5>
            <p class="text-secondary small mb-0">
                Pilih jadwal mata kuliah yang ingin diajukan.
            </p>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Ruangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jadwalTersedia as $jadwal)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $jadwal->mataKuliah->nama_mk ?? '-' }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $jadwal->mataKuliah->kode_mk ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $jadwal->mataKuliah->sks ?? 0 }} SKS
                                </td>

                                <td>
                                    {{ $jadwal->dosen->nama ?? '-' }}
                                </td>

                                <td>{{ $jadwal->hari }}</td>

                                <td>
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($jadwal->jam_selesai, 0, 5) }}
                                </td>

                                <td>{{ $jadwal->ruangan ?? '-' }}</td>

                                <td class="text-center">
                                    <form action="{{ route('krs.store') }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin mengajukan mata kuliah ini?')">
                                        @csrf

                                        <input type="hidden"
                                               name="jadwal_kuliah_id"
                                               value="{{ $jadwal->id }}">

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            <i class="bi bi-plus-circle me-1"></i>
                                            Ambil
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-journal-x fs-1 text-secondary"></i>
                                    <p class="fw-semibold mt-2 mb-1">
                                        Belum Ada Mata Kuliah Tersedia
                                    </p>
                                    <small class="text-secondary">
                                        Jadwal mata kuliah belum tersedia atau semua jadwal sudah diajukan.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    {{-- RIWAYAT PENGAJUAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1">Riwayat Pengajuan KRS</h5>
            <p class="text-secondary small mb-0">
                Pantau status persetujuan mata kuliah yang kamu ajukan.
            </p>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Catatan Dosen</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengajuanSaya as $krs)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $krs->jadwalKuliah->mataKuliah->nama_mk ?? '-' }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $krs->jadwalKuliah->mataKuliah->sks ?? 0 }} SKS
                                    </small>
                                </td>

                                <td>
                                    {{ $krs->jadwalKuliah->dosen->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $krs->jadwalKuliah->hari ?? '-' }}
                                    <br>
                                    <small class="text-secondary">
                                        {{ substr($krs->jadwalKuliah->jam_mulai ?? '', 0, 5) }}
                                        -
                                        {{ substr($krs->jadwalKuliah->jam_selesai ?? '', 0, 5) }}
                                    </small>
                                </td>

                                <td>
                                    @if($krs->status === 'menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif($krs->status === 'disetujui')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $krs->catatan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">
                                    Belum ada pengajuan mata kuliah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
@endsection
