
@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Detail Dosen</h4>

            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <small class="text-muted">NIDN</small>
                <h6>{{ $dosen->nidn }}</h6>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted">Nama Dosen</small>
                <h6>{{ $dosen->nama }}</h6>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted">Program Studi</small>
                <h6>{{ $dosen->program_studi ?? '-' }}</h6>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted">Email</small>
                <h6>{{ $dosen->email ?? '-' }}</h6>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted">Nomor HP</small>
                <h6>{{ $dosen->no_hp ?? '-' }}</h6>
            </div>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Jadwal Mengajar</h5>

        @if($dosen->jadwalKuliah->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Mata Kuliah</th>
                            <th>Kelas</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Ruangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($dosen->jadwalKuliah as $jadwal)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $jadwal->mataKuliah->nama_mk ?? '-' }}</td>
                                <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ $jadwal->hari }}</td>
                                <td>
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($jadwal->jam_selesai, 0, 5) }}
                                </td>
                                <td>{{ $jadwal->ruangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Belum ada jadwal mengajar.</p>
        @endif

    </div>
</div>
@endsection
