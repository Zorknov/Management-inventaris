<?php

namespace App\Http\Controllers;
use App\Models\Alatolga;
use Illuminate\Http\Request;

class AlatolgaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $alat = Alatolga::orderBy('created_at', 'desc')->paginate(10);
    return view('alat.index', compact('alat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validatedata = request()->validate([
                "nama_barang" => "required",
                "jumlah_barang" => "required",
                "status_barang" => "required|string",
                "gambar" => "image|file|mimes:jpg,jpeg,png,gif,svg",
        ]);

        if ($request->file('gambar')) {
            $validatedata['gambar'] = $request->file('gambar')->store('post-images', 'public');
        }
        Alatolga::create($validatedata);
            return redirect()->route('alat.index')->with('success', 'Produk berhasil ditambahkan!');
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
         $alat = Alatolga::findOrFail($id);
        return view('alat.edit', compact('alat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $validatedata = $request->validate([
                "nama_barang" => "required",
                "jumlah_barang" => "required",
                "status_barang" => "required|string",
                "gambar" => "nullable|image|file|mimes:jpg,jpeg,png,gif,svg|max:2048",
]);

$alat = Alatolga::findOrFail($id);

// kalau ada file baru
if ($request->file('gambar')) {
    // hapus gambar lama (optional)
    if ($alat->gambar && \Storage::disk('public')->exists($alat->gambar)) {
        \Storage::disk('public')->delete($alat->gambar);
    }

    // simpan gambar baru
    $validatedata['gambar'] = $request->file('gambar')->store('post-images', 'public');
} else {
    // kalau tidak ada upload baru, pakai gambar lama
    $validatedata['gambar'] = $alat->gambar;
}

// update ke DB
$alat->update($validatedata);

return redirect()->route('alat.index')->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $alat = Alatolga::findOrFail($id);
        $alat->delete();
        return redirect()->route('alat.index');
    }
}
