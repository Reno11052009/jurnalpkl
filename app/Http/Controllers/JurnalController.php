<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JurnalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $jurnals = auth()->user()->jurnal()->latest()->paginate(10);
        return view('jurnal.index', compact('jurnals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('jurnal.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jam_datang' => ['required', 'date_format:H:i'],
            'jam_pulang' => ['required', 'date_format:H:i'],
            'kegiatan' => ['required', 'string'],
            'langkah' => ['required', 'string'],
            'alat_bahan' => ['required', 'string'],
        ]);

        auth()->user()->jurnal()->create([
            'tanggal' => now()->toDateString(),
            'jam_datang' => $validated['jam_datang'],
            'jam_pulang' => $validated['jam_pulang'],
            'kegiatan' => $validated['kegiatan'],
            'langkah' => $validated['langkah'],
            'alat_bahan' => $validated['alat_bahan'],
        ]);

        return redirect()->route('jurnal.index')->with('success', 'Jurnal berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jurnal $jurnal): View
    {
        // Check if user owns this jurnal
        if (auth()->user()->id !== $jurnal->user_id) {
            abort(403);
        }

        return view('jurnal.show', compact('jurnal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurnal $jurnal): View
    {
        // Check if user owns this jurnal
        if (auth()->user()->id !== $jurnal->user_id) {
            abort(403);
        }

        return view('jurnal.edit', compact('jurnal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurnal $jurnal): RedirectResponse
    {
        // Check if user owns this jurnal
        if (auth()->user()->id !== $jurnal->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'jam_datang' => ['required', 'date_format:H:i'],
            'jam_pulang' => ['required', 'date_format:H:i'],
            'kegiatan' => ['required', 'string'],
            'langkah' => ['required', 'string'],
            'alat_bahan' => ['required', 'string'],
        ]);

        $jurnal->update($validated);

        return redirect()->route('jurnal.index')->with('success', 'Jurnal berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurnal $jurnal): RedirectResponse
    {
        // Check if user owns this jurnal
        if (auth()->user()->id !== $jurnal->user_id) {
            abort(403);
        }

        $jurnal->delete();

        return redirect()->route('jurnal.index')->with('success', 'Jurnal berhasil dihapus');
    }
}
