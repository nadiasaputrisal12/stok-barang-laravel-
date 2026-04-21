<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
</head>
<body>
    @extends('layouts.app')

@section('content')
<div class="edit-wrapper">
    <div class="edit-card">

        <div class="edit-title">Edit Barang</div>

        <form action="/barang/{{ $barang->id }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="{{ $barang->nama_barang }}">
            </div>

            <div>
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       value="{{ $barang->kategori }}">
            </div>

            <div>
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="{{ $barang->stok }}">
            </div>

            <div>
                <label class="form-label">Harga</label>
                <input type="text" name="harga" class="form-control"
                       value="{{ $barang->harga }}">
            </div>

            <button type="submit" class="btn-update">
                Update
            </button>
            </form>
            @endsection
    </div>
</div>
</body>
</html>
