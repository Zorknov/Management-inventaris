<?php

namespace App\Http\Controllers;
use App\Models\Pinjam;
use Illuminate\Http\Request;

class PinjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $pinjam = Pinjam::orderBy('created_at', 'desc')->paginate(10);
        return view('pinjam.index', compact('pinjam'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pinjam.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
    'nama_peminjam'   => 'required|string|max:255',
    'nama_barang'    => 'required|string|max:255',
    'jumlah_barang'   => 'required|string',
    'tanggal_pinjam'  => 'required|date',
    'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
]);

        Pinjam::create($validated);

        return redirect()->route('pinjam.index')
                         ->with('success', 'Peminjaman berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $pinjam = Pinjam::findOrFail($id);
        return view('pinjam.edit', compact('pinjam'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $validatedata = $request->validate([
        'nama_peminjam'   => 'required|string|max:255',
        'nama_barang'    => 'required|string|max:255',
        'jumlah_barang'   => 'required|integer|min:1',
        'tanggal_pinjam'  => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
    ]);

    $pinjam = Pinjam::findOrFail($id);

    // update ke DB
    $pinjam->update($validatedata);

    return redirect()->route('pinjam.index')->with('success', 'Data pinjam berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pinjam = Pinjam::findOrFail($id);
        $pinjam->delete();
        return redirect()->route('pinjam.index'); 
    }
}
