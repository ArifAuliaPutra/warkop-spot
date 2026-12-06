<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFacilityController extends Controller
{
    /**
     * Tampilkan daftar fasilitas.
     */
    public function index(): View
    {
        $facilities = Facility::withCount('warkops')->orderBy('name')->get();

        return view('admin.facilities.index', compact('facilities'));
    }

    /**
     * Simpan fasilitas baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:facilities,name'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.unique' => 'Fasilitas dengan nama tersebut sudah ada.',
            'name.max' => 'Nama fasilitas maksimal 100 karakter.',
        ]);

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    /**
     * Hapus fasilitas.
     */
    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
