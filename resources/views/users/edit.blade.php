
@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Akun Pengguna</h4>
        <p class="text-secondary mb-0">
            Perbarui informasi akun dan hubungan dengan data Dosen atau Mahasiswa.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pengguna</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Login</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role Pengguna</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="dosen" {{ old('role', $user->role) == 'dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="mahasiswa" {{ old('role', $user->role) == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3" id="dosenField" style="display:none;">
                        <label class="form-label">Hubungkan Data Dosen</label>
                        <select name="dosen_id" id="dosen_id" class="form-select">
                            <option value="">-- Pilih Dosen --</option>
                            @foreach($dosen as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('dosen_id', $user->dosen?->id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }} ({{ $item->nidn }})
                                </option>
                            @endforeach
                        </select>
                        @if($dosen->isEmpty())
                            <small class="text-danger">Tidak ada data Dosen yang tersedia.</small>
                        @endif
                    </div>

                    <div class="col-md-6 mb-3" id="mahasiswaField" style="display:none;">
                        <label class="form-label">Hubungkan Data Mahasiswa</label>
                        <select name="mahasiswa_id" id="mahasiswa_id" class="form-select">
                            <option value="">-- Pilih Mahasiswa --</option>
                            @foreach($mahasiswa as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('mahasiswa_id', $user->mahasiswa?->id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }} ({{ $item->nim }})
                                </option>
                            @endforeach
                        </select>
                        @if($mahasiswa->isEmpty())
                            <small class="text-danger">Tidak ada data Mahasiswa yang tersedia.</small>
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Kosongkan jika tidak ingin mengganti password">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const dosenField = document.getElementById('dosenField');
    const mahasiswaField = document.getElementById('mahasiswaField');
    const dosenSelect = document.getElementById('dosen_id');
    const mahasiswaSelect = document.getElementById('mahasiswa_id');

    function updateRoleFields() {
        const role = roleSelect.value;

        dosenField.style.display = role === 'dosen' ? 'block' : 'none';
        mahasiswaField.style.display = role === 'mahasiswa' ? 'block' : 'none';

        dosenSelect.required = role === 'dosen';
        mahasiswaSelect.required = role === 'mahasiswa';
    }

    roleSelect.addEventListener('change', updateRoleFields);
    updateRoleFields();
</script>
@endsection
