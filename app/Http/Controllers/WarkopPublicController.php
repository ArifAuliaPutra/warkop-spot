<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Report;
use App\Models\Warkop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WarkopPublicController extends Controller
{
    /**
     * Tampilkan daftar warkop dengan pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $query = Warkop::query()
            ->with(['facilities', 'reports' => fn ($q) => $q->latest()->limit(1)]);

        if ($request->filled('q')) {
            $keyword = $request->string('q')->toString();
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('area', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->string('status')->toString());
        }

        if ($request->filled('facility_id')) {
            $facilityId = (int) $request->input('facility_id');
            $query->whereHas('facilities', fn ($q) => $q->where('facilities.id', $facilityId));
        }

        $warkops = $query->orderBy('name')->paginate(12)->withQueryString();

        $facilities = Facility::orderBy('name')->get();

        $stats = [
            'total' => Warkop::count(),
            'sepi' => Warkop::where('current_status', 'sepi')->count(),
            'laporan_hari_ini' => Report::whereDate('created_at', today())->count(),
        ];

        return view('warkops.index', compact('warkops', 'facilities', 'stats'));
    }

    /**
     * Tampilkan detail warkop beserta riwayat laporan.
     */
    public function show(Warkop $warkop): View
    {
        $warkop->load(['facilities', 'reports' => fn ($q) => $q->latest()->limit(20)]);

        return view('warkops.show', compact('warkop'));
    }

    /**
     * Simpan laporan kondisi terbaru dari pengunjung.
     */
    public function storeReport(Request $request, Warkop $warkop): RedirectResponse
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:sepi,sedang,penuh'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'reporter_name.required' => 'Nama panggilan wajib diisi.',
            'reporter_name.max' => 'Nama panggilan maksimal 100 karakter.',
            'status.required' => 'Status keramaian wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'note.max' => 'Catatan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($warkop, $validated) {
            Report::create([
                'warkop_id' => $warkop->id,
                'reporter_name' => $validated['reporter_name'],
                'status' => $validated['status'],
                'note' => $validated['note'] ?? null,
            ]);

            $warkop->update(['current_status' => $validated['status']]);
        });

        return back()->with('success', 'Laporan kondisi berhasil dikirim. Terima kasih!');
    }
}
