<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function all()
    {
        $rumahSakits = RumahSakit::all();
        return response()->json($rumahSakits);
    }

    public function index()
    {
        $rumahSakits = RumahSakit::all();
        return view('rumah_sakit.index', compact('rumahSakits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        RumahSakit::create($request->only('nama', 'alamat', 'email', 'telepon'));

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }

    public function update(Request $request, RumahSakit $rumah_sakit)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        $rumah_sakit->update($request->only('nama', 'alamat', 'email', 'telepon'));

        return response()->json([
            'success' => true,
            'rumah_sakit' => $rumah_sakit
        ]);
    }

    public function destroy(RumahSakit $rumah_sakit)
    {
        $rumah_sakit->delete();
        return response()->json(['success' => true]);
    }
}
