<x-layouts.app title="Kurangi Stok Obat">
    <div class="container-fluid px-4 mt-4">
        <h1 class="mb-4">Kurangi Stok: {{ $obat->nama_obat }}</h1>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('obat.storeReduceStok', $obat->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Jumlah yang dikurangi</label>
                        <input type="number" name="qty" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan (opsional)</label>
                        <textarea name="keterangan" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Kurangi Stok</button>
                    <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
