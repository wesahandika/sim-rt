<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100', 'unique:jabatans,nama_jabatan'],
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Jabatan tersebut sudah ada dalam daftar.',
        ]);

        $jabatan = Jabatan::create([
            'nama_jabatan' => trim($validated['nama_jabatan']),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Jabatan "'.$jabatan->nama_jabatan.'" berhasil ditambahkan.',
                'jabatan' => $jabatan,
            ], 201);
        }

        return back()->with('success', 'Jabatan "'.$jabatan->nama_jabatan.'" berhasil ditambahkan.');
    }

    public function destroy(Request $request, Jabatan $jabatan): JsonResponse|RedirectResponse
    {
        $nama = $jabatan->nama_jabatan;
        $jabatan->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Jabatan "'.$nama.'" berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Jabatan "'.$nama.'" berhasil dihapus.');
    }
}
