<?php

namespace App\Http\Controllers;

use App\Models\Perangkat;
use Illuminate\Http\Request;

class PerangkatController extends Controller
{
    public function index()
    {
        $perangkat = Perangkat::latest()->paginate(10);

        return view('perangkat.index', compact('perangkat'));
    }

    public function create()
    {
        return view('perangkat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_perangkat' => 'required|string|max:100|unique:perangkat,kode_perangkat',
            'nama_perangkat' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Perangkat::create($validated);

        return redirect()->route('perangkat.index')
            ->with('success', 'Perangkat berhasil ditambahkan.');
    }

    public function show(Perangkat $perangkat)
    {
        $perangkat->load('sesiPerkuliahan');

        return view('perangkat.show', compact('perangkat'));
    }

    public function edit(Perangkat $perangkat)
    {
        return view('perangkat.edit', compact('perangkat'));
    }

    public function update(Request $request, Perangkat $perangkat)
    {
        $validated = $request->validate([
            'kode_perangkat' => 'required|string|max:100|unique:perangkat,kode_perangkat,' . $perangkat->id,
            'nama_perangkat' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $perangkat->update($validated);

        return redirect()->route('perangkat.index')
            ->with('success', 'Data perangkat berhasil diperbarui.');
    }

    public function destroy(Perangkat $perangkat)
    {
        if ($perangkat->sesiPerkuliahan()->exists()) {
            return redirect()->route('perangkat.index')
                ->with('error', 'Perangkat tidak dapat dihapus karena sudah digunakan dalam sesi perkuliahan.');
        }

        $perangkat->delete();

        return redirect()->route('perangkat.index')
            ->with('success', 'Perangkat berhasil dihapus.');
    }
}
