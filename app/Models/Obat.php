<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat', 
        'kemasan',
        'harga',
        'stok',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
    ];

    public function detailPeriksas(){
        return $this->hasMany(DetailPeriksa::class, 'id_obat');
    }

    public function stokLogs()
    {
    return $this->hasMany(StokLog::class, 'obat_id');
    }

    public function updateStok($qty, $type = 'manual', $keterangan = null, $userId = null)
    {
    // Kurangi atau tambah stok
    if ($type === 'kurang') {
        if ($this->stok < $qty) {
            throw new \Exception("Stok obat tidak mencukupi!");
        }

        $this->stok -= $qty;
    } else {
        $this->stok += $qty;
    }

    $this->save();

    // Catat log
    $this->stokLogs()->create([
        'qty_change' => $qty,
        'type' => $type,
        'keterangan' => $keterangan,
        'user_id' => $userId ?? auth()->id(),
    ]);
    }

}
