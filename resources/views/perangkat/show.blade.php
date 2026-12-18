
@extends('layouts.app')

@section('title', 'Detail Perangkat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Perangkat</h4>
        <p class="text-muted mb-0">Informasi perangkat fingerprint.</p>
    </div>
    <a href="{{ route('perangkat.index') }}" class="btn btn-light border">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="bg-primary bg-opacity-10 rounded p-3">
                <i class="fas fa-fingerprint text-primary fa-2x"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">{{ $perangkat->nama_perangkat }}</h5>
                <span class="text-muted">{{ $perangkat->kode_perangkat }}</span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Lokasi</small>
                <strong>{{ $perangkat->lokasi }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">IP Address</small>
                <strong>{{ $perangkat->ip_address ?? '-' }}</strong>
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Status</small>
                @if($perangkat->status == 'aktif')
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </div>

            <div class="col-md-6 mb-4">
                <small class="text-muted d-block mb-1">Terakhir Terhubung</small>
                <strong>
                    {{ $perangkat->last_seen ? $perangkat->last_seen->format('d/m/Y H:i:s') : 'Belum terhubung' }}
                </strong>
            </div>
        </div>

        <hr>

        <h6 class="fw-bold mb-3">Riwayat Sesi Perkuliahan</h6>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Status Sesi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perangkat->sesiPerkuliahan as $sesi)
                    <tr>
                        <td>Pertemuan ke-{{ $sesi->pertemuan_ke }}</td>
                        <td>{{ \Carbon\Carbon::parse($sesi->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($sesi->status) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Belum ada riwayat sesi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('perangkat.edit', $perangkat->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit Perangkat
            </a>
        </div>
    </div>
</div>
@endsection
