<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{

    public function all()
    {
        $pasiens = Pasien::with('rumahSakit')->get();
        return response()->json($pasiens);
    }

    public function index()
    {
        $pasiens = Pasien::with('rumahSakit')->get();
        $rumahSakits = RumahSakit::all();
        return view('pasiens.index', compact('pasiens', 'rumahSakits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:20',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        Pasien::create($request->only('nama','alamat','telepon','rumah_sakit_id'));

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:20',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        $pasien->update($request->only('nama','alamat','telepon','rumah_sakit_id'));

        return response()->json(['success' => true]);
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return response()->json(['success' => true]);
    }
}
