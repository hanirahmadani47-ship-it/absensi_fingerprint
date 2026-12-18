<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['dosen', 'mahasiswa'])
            ->latest()
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $dosen = Dosen::whereNull('user_id')->orderBy('nama')->get();
        $mahasiswa = Mahasiswa::whereNull('user_id')->orderBy('nama')->get();

        return view('users.create', compact('dosen', 'mahasiswa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,dosen,mahasiswa',
            'dosen_id' => [
                'nullable',
                'required_if:role,dosen',
                Rule::exists('dosen', 'id')->where(
                    fn ($query) => $query->whereNull('user_id')
                ),
            ],
            'mahasiswa_id' => [
                'nullable',
                'required_if:role,mahasiswa',
                Rule::exists('mahasiswa', 'id')->where(
                    fn ($query) => $query->whereNull('user_id')
                ),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($user->role === 'dosen') {
                Dosen::where('id', $validated['dosen_id'])
                    ->update(['user_id' => $user->id]);
            }

            if ($user->role === 'mahasiswa') {
                Mahasiswa::where('id', $validated['mahasiswa_id'])
                    ->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $dosen = Dosen::whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('nama')
            ->get();

        $mahasiswa = Mahasiswa::whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('nama')
            ->get();

        $user->load(['dosen', 'mahasiswa']);

        return view('users.edit', compact('user', 'dosen', 'mahasiswa'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:admin,dosen,mahasiswa',
            'password' => 'nullable|string|min:8',
            'password_confirmation' => 'required_with:password|same:password',
            'dosen_id' => [
                'nullable',
                'required_if:role,dosen',
                Rule::exists('dosen', 'id')->where(
                    fn ($query) => $query->whereNull('user_id')
                        ->orWhere('user_id', $user->id)
                ),
            ],
            'mahasiswa_id' => [
                'nullable',
                'required_if:role,mahasiswa',
                Rule::exists('mahasiswa', 'id')->where(
                    fn ($query) => $query->whereNull('user_id')
                        ->orWhere('user_id', $user->id)
                ),
            ],
        ]);

        DB::transaction(function () use ($validated, $user) {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            // Lepaskan hubungan lama terlebih dahulu.
            Dosen::where('user_id', $user->id)
                ->update(['user_id' => null]);

            Mahasiswa::where('user_id', $user->id)
                ->update(['user_id' => null]);

            // Hubungkan dengan data sesuai role terbaru.
            if ($user->role === 'dosen') {
                Dosen::where('id', $validated['dosen_id'])
                    ->update(['user_id' => $user->id]);
            }

            if ($user->role === 'mahasiswa') {
                Mahasiswa::where('id', $validated['mahasiswa_id'])
                    ->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        DB::transaction(function () use ($user) {
            Dosen::where('user_id', $user->id)
                ->update(['user_id' => null]);

            Mahasiswa::where('user_id', $user->id)
                ->update(['user_id' => null]);

            $user->delete();
        });

        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
