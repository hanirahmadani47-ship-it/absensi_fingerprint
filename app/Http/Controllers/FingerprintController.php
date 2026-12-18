<?php

namespace App\Http\Controllers;

use App\Models\Fingerprint;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class FingerprintController extends Controller
{
    public function index()
    {
        $fingerprint = Fingerprint::with('mahasiswa')
            ->latest()
            ->paginate(10);

        return view('fingerprint.index', compact('fingerprint'));
    }

    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('fingerprint.create', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'fingerprint_id' => 'required|integer|min:1|unique:fingerprints,fingerprint_id',
            'is_active' => 'required|boolean',
        ]);

        Fingerprint::create($validated + [
            'registered_at' => now(),
        ]);

        return redirect()->route('fingerprint.index')
            ->with('success', 'Data fingerprint berhasil ditambahkan.');
    }

    public function show(Fingerprint $fingerprint)
    {
        $fingerprint->load('mahasiswa');

        return view('fingerprint.show', compact('fingerprint'));
    }

    public function edit(Fingerprint $fingerprint)
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('fingerprint.edit', compact('fingerprint', 'mahasiswa'));
    }

    public function update(Request $request, Fingerprint $fingerprint)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'fingerprint_id' => 'required|integer|min:1|unique:fingerprints,fingerprint_id,' . $fingerprint->id,
            'is_active' => 'required|boolean',
        ]);

        $fingerprint->update($validated);

        return redirect()->route('fingerprint.index')
            ->with('success', 'Data fingerprint berhasil diperbarui.');
    }

    public function destroy(Fingerprint $fingerprint)
    {
        $fingerprint->delete();

        return redirect()->route('fingerprint.index')
            ->with('success', 'Data fingerprint berhasil dihapus.');
    }
}
