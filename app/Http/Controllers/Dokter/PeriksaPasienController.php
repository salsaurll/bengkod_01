<?php

namespace App\Http\Controllers\dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PeriksaPasienController extends Controller
{
    public function index(){
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
        ->whereHas('jadwalPeriksa', function ($query) use ($dokterId)
        {
            $query->where('id_dokter', $dokterId);
        })
        ->orderBy('no_antrian')
        ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }
    public function create($id){
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }
    public function store(Request $request){
        $request->validate([
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer'
        ]);

        $obatIds = json_decode($request->obat_json, true);

        // validasi stok semua obat
        foreach ($obatIds as $item) {
            $obat = Obat::find($item['id']);
            $qty = $item['qty'] ?? 1;
            if ($obat->stok < $qty) {
                return back()->with('error', "Stok obat {$obat->nama_obat} tidak cukup");
            }
        }

        $periksa = Periksa::create([
            'id_daftar_poli' => $request->id_daftar_poli,
            'tgl_periksa' => now(),
            'catatan' => $request->catatan,
            'biaya_periksa' => $request->biaya_periksa + 150000,
        ]);

        foreach ($obatIds as $item) {
            $obat = Obat::find($item['id']);
            $qty = $item['qty'] ?? 1;

              DetailPeriksa::create([
                'id_periksa' => $periksa->id,
                'id_obat' => $obat->id,
                'qty' => $qty,
            ]);
            
            // $obat = Obat::find($idObat);

            $obat->updateStok($qty, 'kurang', "Dipakai pada pemeriksaan ID: {$periksa->id}");

        // // Validasi stok obat sebelum simpan
        // if ($obat->stok < 1) {
        //     return back()->with('error', "Stok obat *{$obat->nama_obat}* habis! Tidak bisa dipilih.");
        // }

        // // Kurangi stok otomatis menggunakan method helper (yang tadi dibuat)
        // try {
        //     $obat->updateStok(1, 'kurang', "Dipakai pada pemeriksaan ID: {$periksa->id}");
        // } catch (\Exception $e) {
        //     return back()->with('error', $e->getMessage());
        // }
            
           
        }

        return redirect()->route('periksa-pasien.index')
            ->with('success','Data periksa berhasil disimpan dan stok obat terupdate.');
    }
}
