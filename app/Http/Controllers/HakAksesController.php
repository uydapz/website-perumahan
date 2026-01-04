<?php

namespace App\Http\Controllers;

use App\Models\{Jabatan, Akses};
use Illuminate\Http\Request;

class HakAksesController extends Controller
{
    public function __construct()
    {
        app()->setLocale('id');
    }

    public function index()
    {
        // Get the first jabatan as the default selected jabatan
        $selectedJabatan = Jabatan::first();

        return view('components.pages.hak-akses', [
            'title' => 'Hak Akses',
            'induk' => 'Master Data',
            'jabatan' => Jabatan::with(['hakAkses', 'user'])->get(),
            'akses' => Akses::all(),
        ], compact(['selectedJabatan']));
    }

    public function getAkses($jabatanId)
    {
        // Retrieve the available accesses
        $akses = Akses::all();

        // Retrieve the selected accesses for the given jabatanId
        $selectedAkses = Jabatan::find($jabatanId)->hakAkses->pluck('akses_id')->toArray();

        // Prepare the data to send to the frontend
        $data = $akses->map(function ($akses) use ($selectedAkses) {
            return [
                'id' => $akses->id,
                'akses' => $akses->akses,
                'checked' => in_array($akses->id, $selectedAkses),
            ];
        });

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->save();
    
        $jabatan->akses()->sync($request->input('hak_akses', []));
    
        return redirect()->back()->with('success', 'Hak akses diperbarui.');
    }
}
