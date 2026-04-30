<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use Illuminate\Http\Request;

class DiseaseApiController extends Controller
{
    // GET semua data
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Disease::latest()->get()
        ]);
    }

    // GET detail
    public function show($id)
    {
        $disease = Disease::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $disease
        ]);
    }

    // POST tambah data
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'solusi' => 'required',
        ]);

        $disease = Disease::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $disease
        ], 201);
    }

    // PUT update
    public function update(Request $request, $id)
    {
        $disease = Disease::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'solusi' => 'required',
        ]);

        $disease->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $disease
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $disease = Disease::findOrFail($id);
        $disease->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
