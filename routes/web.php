
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalKuliahController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\SesiPerkuliahanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KrsController;

// LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// SEMUA HALAMAN WAJIB LOGIN
Route::middleware('auth')->group(function () {

    // HALAMAN UTAMA SESUAI ROLE
    Route::get('/', function () {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if ($role === 'dosen') {
            return redirect()->route('dashboard.dosen');
        }

        if ($role === 'mahasiswa') {
            return redirect()->route('dashboard.mahasiswa');
        }

        abort(403, 'Role tidak dikenali.');
    })->name('dashboard');

    // ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::get('/dashboard/admin', function () {
            return view('dashboard.admin');
        })->name('dashboard.admin');

        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::resource('mahasiswa', MahasiswaController::class);

        Route::resource('dosen', DosenController::class);

        Route::resource('kelas', KelasController::class)
            ->parameters(['kelas' => 'kelas']);

        Route::resource('mata-kuliah', MataKuliahController::class)
            ->names('mata_kuliah')
            ->parameters(['mata-kuliah' => 'mataKuliah']);

        Route::resource('jadwal-kuliah', JadwalKuliahController::class)
            ->names('jadwal_kuliah')
            ->parameters(['jadwal-kuliah' => 'jadwalKuliah']);

        Route::resource('perangkat', PerangkatController::class);

        Route::resource('fingerprint', FingerprintController::class);
    });

    // DOSEN
    Route::middleware('role:dosen')->group(function () {

        Route::get('/dashboard/dosen', [DashboardController::class, 'dosen'])
            ->name('dashboard.dosen');

        Route::get('/persetujuan-krs', [KrsController::class, 'persetujuan'])
            ->name('krs.persetujuan');

        Route::post('/persetujuan-krs/{kr}/status', [KrsController::class, 'updateStatus'])
            ->name('krs.updateStatus');
    });

    // MAHASISWA
    Route::middleware('role:mahasiswa')->group(function () {

        Route::get('/dashboard/mahasiswa', [DashboardController::class, 'mahasiswa'])
            ->name('dashboard.mahasiswa');

        Route::get('/krs', [KrsController::class, 'index'])
            ->name('krs.index');

        Route::post('/krs', [KrsController::class, 'store'])
            ->name('krs.store');
    });

    // SESI PERKULIAHAN DAN ABSENSI
    // ADMIN DAN DOSEN
    Route::middleware('role:admin,dosen')->group(function () {

        Route::resource('sesi-perkuliahan', SesiPerkuliahanController::class)
            ->except(['edit', 'update', 'destroy'])
            ->parameters(['sesi-perkuliahan' => 'sesiPerkuliahan']);

        Route::post(
            '/sesi-perkuliahan/{sesiPerkuliahan}/buka',
            [SesiPerkuliahanController::class, 'buka']
        )->name('sesi-perkuliahan.buka');

        Route::post(
            '/sesi-perkuliahan/{sesiPerkuliahan}/tutup',
            [SesiPerkuliahanController::class, 'tutup']
        )->name('sesi-perkuliahan.tutup');

        Route::resource('absensi', AbsensiController::class)
            ->only(['index', 'show', 'update', 'destroy']);
    });

});
