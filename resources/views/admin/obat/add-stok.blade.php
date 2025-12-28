<x-layouts.app title="Tambah Stok Obat">
    <div class="container-fluid px-4 mt-4">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <h1 class="mb-4">Tambah Stok: {{ $obat->nama_obat }}</h1>

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('obat.storeStok', $obat->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah Stok</label>
                                <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required>
                            </div>
                            <button type="submit" class="btn btn-success">Tambah Stok</button>
                            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
