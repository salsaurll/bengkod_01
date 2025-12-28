<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(){
        $obats = Obat::all();
        return view('admin.obat.index', compact('obats'));
    }

    public function create(){
        return view('admin.obat.create');
    }

    public function store(Request $request){
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'required|string',
            'harga' => 'required|integer',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga
        ]);

        return redirect()->route('obat.index')
            ->with('message','Data Obat Berhasil dibuat')
            ->with('type','success');
    }

    public function edit(string $id){
        $obat = Obat::findOrFail($id);
        // return view('admin.obat.edit', compact('obat'));
        return view('admin.obat.edit')->with([
            'obat'=> $obat
        ]);
        // sama saja seperti compact('obat') -> bedanya bisa ubah nama key
    }

    public function update(Request $request, string $id){
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'nullable|string',
            'harga' => 'required|integer',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga
        ]);

        return redirect()->route('obat.index')
            ->with('message','Data Obat berhasil di edit')
            ->with('type', 'success');
    }

    public function destroy(string $id){
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()->route('obat.index')
            ->with('message','Data Obat berhasil di Hapus')
            ->with('type','success');
    }

    // Menampilkan form tambah stok
    public function addStok($id)
    {
        $obat = Obat::findOrFail($id);
        return view('admin.obat.add-stok', compact('obat'));
    }

    // Menyimpan stok baru
    public function storeStok(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $obat = Obat::findOrFail($id);

        // Kurangi atau tambah stok via method di model
        $obat->updateStok(
            $request->jumlah,
            'tambah',
            "Penambahan stok manual oleh admin"
        );

        return redirect()->route('obat.index')->with([
            'message' => 'Stok berhasil ditambahkan!',
            'type' => 'success'
        ]);
    }

    //kurangi stok
    public function reduceStok($id){
    $obat = Obat::findOrFail($id);
    return view('admin.obat.reduce-stok', compact('obat'));
    }

    // Simpan Pengurangan stok
    public function storeReduceStok(Request $request, $id){
        $request->validate([
            'qty' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $obat = Obat::findOrFail($id);

        try {
            $obat->updateStok($request->qty, 'kurang', $request->keterangan);
        } catch (\Exception $e){
            return back()->with('message', $e->getMessage())->with('type','danger');
        }

        return redirect()->route('obat.index')
            ->with('message','Stok berhasil dikurangi')
            ->with('type','success');
    }

}