@extends('layouts.app')

@section('content')

<h1>Tambah Barang</h1>

<form action="/barang" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

@endsection
