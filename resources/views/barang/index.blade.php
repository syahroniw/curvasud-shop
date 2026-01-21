<!DOCTYPE html>
<html>
<head>
    <title>Curva Sud Shop - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

    <h2>Manajemen Stok Curva Sud Shop 1976</h2>

    <div class="card p-3 my-4">
        <h5>Tambah Barang Baru</h5>
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col"><input type="text" name="nama_barang" class="form-control" placeholder="Nama Barang" required></div>
                <div class="col"><input type="number" name="harga" class="form-control" placeholder="Harga" required></div>
                <div class="col"><input type="number" name="stok" class="form-control" placeholder="Stok" required></div>
                <div class="col"><button type="submit" class="btn btn-primary">Simpan</button></div>
            </div>
        </form>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_barang as $item)
            <tr>
                <td>{{ $item->id_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>Rp {{ number_format($item->harga) }}</td>
                <td>{{ $item->stok }}</td>
                <td>
                  <a href="{{ route('barang.edit', $item->id_barang) }}" class="btn btn-warning btn-sm">Edit<a>
                    
                    <form action="{{ route('barang.destroy', $item->id_barang) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>