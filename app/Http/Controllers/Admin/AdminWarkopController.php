<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Warkop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminWarkopController extends Controller
{
    /**
     * Tampilkan daftar seluruh warkop.
     */
    public function index(): View
    {
        $warkops = Warkop::with(['facilities', 'reports'])->orderBy('name')->get();

        return view('admin.warkops.index', compact('warkops'));
    }

    /**
     * Tampilkan form tambah warkop.
     */
    public function create(): View
    {
        $facilities = Facility::orderBy('name')->get();

        return view('admin.warkops.create', compact('facilities'));
    }

    /**
     * Simpan warkop baru beserta relasi fasilitas.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateWarkop($request);

        DB::transaction(function () use ($validated, $request) {
            $warkop = Warkop::create($validated);
            $warkop->facilities()->attach($request->input('facilities', []));
        });

        return redirect()->route('admin.warkops.index')->with('success', 'Warkop berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit warkop.
     */
    public function edit(Warkop $warkop): View
    {
        $warkop->load('facilities');
        $facilities = Facility::orderBy('name')->get();

        return view('admin.warkops.edit', compact('warkop', 'facilities'));
    }

    /**
     * Perbarui data warkop dan sinkronkan fasilitas.
     */
    public function update(Request $request, Warkop $warkop): RedirectResponse
    {
        $validated = $this->validateWarkop($request);

        DB::transaction(function () use ($warkop, $validated, $request) {
            $warkop->update($validated);
            $warkop->facilities()->sync($request->input('facilities', []));
        });

        return redirect()->route('admin.warkops.index')->with('success', 'Data warkop berhasil diperbarui.');
    }

    /**
     * Hapus warkop.
     */
    public function destroy(Warkop $warkop): RedirectResponse
    {
        $warkop->delete();

        return redirect()->route('admin.warkops.index')->with('success', 'Warkop berhasil dihapus.');
    }

    /**
     * Validasi data warkop dari request.
     *
     * @return array<string, mixed>
     */
    private function validateWarkop(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'area' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'outlet_estimate' => ['required', 'integer', 'min:0'],
            'open_hours' => ['required', 'string', 'max:50'],
            'current_status' => ['required', 'in:sepi,sedang,penuh'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ], [
            'name.required' => 'Nama warkop wajib diisi.',
            'name.max' => 'Nama warkop maksimal 150 karakter.',
            'area.required' => 'Area wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'outlet_estimate.required' => 'Estimasi colokan wajib diisi.',
            'outlet_estimate.integer' => 'Estimasi colokan harus berupa angka.',
            'open_hours.required' => 'Jam buka wajib diisi.',
            'current_status.required' => 'Status keramaian wajib dipilih.',
            'current_status.in' => 'Status yang dipilih tidak valid.',
            'facilities.*.exists' => 'Fasilitas yang dipilih tidak valid.',
        ]);
    }
}
