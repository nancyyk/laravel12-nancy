<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disease;
use Illuminate\Support\Facades\Storage;

class DiseaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Disease::query();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $diseases = $query->latest()->get();

        return view('diseases.index', compact('diseases'));
    }

    public function create()
    {
        return view('diseases.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required',
            'solusi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = $request->hasFile('gambar')
            ? $request->file('gambar')->store('diseases', 'public')
            : null;

        Disease::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'solusi' => $request->solusi,
            'gambar' => $path
        ]);

        return redirect()->route('diseases.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $disease = Disease::findOrFail($id);
        return view('diseases.edit', compact('disease'));
    }

    public function update(Request $request, string $id)
    {
        $disease = Disease::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required',
            'solusi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // upload baru
        if ($request->hasFile('gambar')) {

            // hapus lama
            if ($disease->gambar) {
                Storage::disk('public')->delete($disease->gambar);
            }

            $path = $request->file('gambar')->store('diseases', 'public');
        } else {
            $path = $disease->gambar;
        }

        $disease->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'solusi' => $request->solusi,
            'gambar' => $path
        ]);

        return redirect()->route('diseases.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $disease = Disease::findOrFail($id);

        // hapus gambar juga
        if ($disease->gambar) {
            Storage::disk('public')->delete($disease->gambar);
        }

        $disease->delete();

        return redirect()->route('diseases.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
