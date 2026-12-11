<?php

namespace App\Http\Controllers;

use App\Models\binType;
use App\Models\location;
use App\Models\WasteCategory;
use Illuminate\Http\Request;

class BinTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $binTypes = binType::all();
        $locs = location::all();
        $wasteCategories = WasteCategory::all();
        return view('dashSetting', compact('binTypes', 'locs', 'wasteCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $request->validate([
            'type_name' => 'required|string|max:255',
            'height_dimension' => 'required|numeric',
            'volume_cap' => 'required|numeric',

        ]);

        binType::create([
            'type_name' => $request->type_name,
            'height_dimension' => $request->height_dimension,
            'volume_cap' => $request->volume_cap,
        ]);

        return redirect()->back()->with('success', 'Tipe tempat sampah berhasil ditambahkan!');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(binType $binType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit(Request $request, $id)
    {
        $binType = binType::findOrFail($id);
        if ($request->input('action') === 'simpan') {
            $request->validate([
                'type_name' => 'required|string|max:255',
                'height_dimension' => 'required|numeric',
                'volume_cap' => 'required|numeric',
            ]);
            $binType->update([
                'type_name' => $request->type_name,
                'height_dimension' => $request->height_dimension,
                'volume_cap' => $request->volume_cap,
            ]);
            return redirect()->back()->with('success', 'Tipe tempat sampah berhasil diperbarui!');
        } elseif ($request->input('action') === 'hapus') {
            $binType->delete();
            return redirect()->back()->with('success', 'Tipe tempat sampah berhasil dihapus!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, binType $binType)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(binType $binType)
    {
        //
    }
}
