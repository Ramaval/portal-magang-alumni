<?php

namespace App\Http\Controllers;

use App\Models\Keahlian;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $query = Lowongan::with(['perusahaan', 'keahlian']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('judul', 'like', "%{$q}%")
                    ->orWhere('bidang', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%")
                    ->orWhereHas('perusahaan', function ($perusahaanQuery) use ($q) {
                        $perusahaanQuery->where('nama', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->input('tipe'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('perusahaan_id')) {
            $query->where('perusahaan_id', $request->input('perusahaan_id'));
        }

        if ($request->filled('keahlian_id')) {
            $keahlianId = $request->input('keahlian_id');
            $query->whereHas('keahlian', function ($keahlianQuery) use ($keahlianId) {
                $keahlianQuery->whereKey($keahlianId);
            });
        }

        $lowongans = $query->latest('id')->paginate(5)->withQueryString();
        $keahlians = Keahlian::orderBy('nama')->get();
        $perusahaans = Perusahaan::orderBy('nama')->get();

        return view('lowongan.index', compact('lowongans', 'keahlians', 'perusahaans'));
    }

    public function create(Request $request)
    {
        $keahlians = Keahlian::orderBy('nama')->get();
        $perusahaans = $request->user()->role === 'admin'
            ? Perusahaan::orderBy('nama')->get()
            : collect();

        return view('lowongan.create', compact('keahlians', 'perusahaans'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateLowongan($request);

        if ($request->user()->role === 'admin') {
            $perusahaan = Perusahaan::findOrFail($validated['perusahaan_id']);
        } else {
            $perusahaan = $request->user()->perusahaan;

            if (! $perusahaan) {
                return back()
                    ->withErrors(['judul' => 'Profil perusahaan belum tersedia untuk akun ini.'])
                    ->withInput();
            }
        }

        $keahlianIds = $validated['keahlian'] ?? [];
        unset($validated['keahlian'], $validated['perusahaan_id']);

        $lowongan = $perusahaan->lowongan()->create($validated);

        if (! empty($keahlianIds)) {
            $lowongan->keahlian()->sync($keahlianIds);
        }

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $lowongan = Lowongan::with(['perusahaan', 'keahlian'])->findOrFail($id);

        return view('lowongan.show', compact('lowongan'));
    }

    public function edit(Request $request, $id)
    {
        $lowongan = Lowongan::with(['perusahaan', 'keahlian'])->findOrFail($id);
        Gate::authorize('manage-lowongan', $lowongan);

        $keahlians = Keahlian::orderBy('nama')->get();
        $perusahaans = $request->user()->role === 'admin'
            ? Perusahaan::orderBy('nama')->get()
            : collect();

        return view('lowongan.edit', compact('lowongan', 'keahlians', 'perusahaans'));
    }

    public function update(Request $request, $id)
    {
        $lowongan = Lowongan::with('perusahaan')->findOrFail($id);
        Gate::authorize('manage-lowongan', $lowongan);

        $validated = $this->validateLowongan($request);

        $keahlianIds = $validated['keahlian'] ?? [];

        if ($request->user()->role === 'admin' && isset($validated['perusahaan_id'])) {
            $lowongan->perusahaan_id = $validated['perusahaan_id'];
        }

        unset($validated['keahlian'], $validated['perusahaan_id']);

        $lowongan->update($validated);
        $lowongan->keahlian()->sync($keahlianIds);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lowongan = Lowongan::with('perusahaan')->findOrFail($id);
        Gate::authorize('manage-lowongan', $lowongan);

        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    private function validateLowongan(Request $request): array
    {
        $perusahaanTable = (new Perusahaan())->getTable();
        $keahlianTable = (new Keahlian())->getTable();

        $rules = [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'bidang' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:magang,full-time,part-time,kontrak'],
            'gaji_min' => ['nullable', 'integer', 'min:0'],
            'gaji_maks' => ['nullable', 'integer', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1', 'max:65535'],
            'batas_lamaran' => ['required', 'date'],
            'status' => ['required', 'in:buka,tutup'],
            'keahlian' => ['nullable', 'array'],
            'keahlian.*' => ['integer', "exists:{$keahlianTable},id"],
        ];

        if ($request->filled('gaji_min')) {
            $rules['gaji_maks'][] = 'gte:gaji_min';
        }

        if ($request->user()->role === 'admin') {
            $rules['perusahaan_id'] = ['required', "exists:{$perusahaanTable},id"];
        }

        return $request->validate($rules);
    }
}
