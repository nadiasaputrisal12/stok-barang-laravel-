@extends('layouts.app')

@section('content')

<form action="/logout" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>

<h1 class="mb-4 fw-bold">
    <i class="bi bi-box-seam"></i> Data Barang
</h1>


{{-- Alert Success --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Search & Filter --}}
<form method="GET" action="/barang" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="keyword"
               value="{{ request('keyword') }}"
               class="form-control shadow-sm"
               placeholder="Cari nama atau kategori">
    </div>

    <div class="col-md-3">
        <select name="kategori" class="form-select shadow-sm">
            <option value="">Semua Kategori</option>
            <option value="Makanan" {{ request('kategori') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
            <option value="Minuman" {{ request('kategori') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
            <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
    </div>

    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100 shadow-sm rounded-pill">
            <i class="bi bi-search"></i> Filter
        </button>
    </div>

    <div class="col-md-2">
        <a href="/barang" class="btn btn-secondary w-100 shadow-sm rounded-pill">
            <i class="bi bi-arrow-clockwise"></i> Reset
        </a>
    </div>
</form>

<a href="/barang/create" class="btn btn-success mb-4 shadow-sm rounded-pill">
    <i class="bi bi-plus-circle"></i> Tambah Barang
</a>

{{-- Dashboard --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow border-0 hover-card">
            <div class="card-body">
                <h6 class="text-muted">
                    <i class="bi bi-boxes"></i> Total Stok
                </h6>
                <h3 class="fw-bold">{{ $totalStok }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow border-0 hover-card">
            <div class="card-body">
                <h6 class="text-muted">
                    <i class="bi bi-cash-stack"></i> Total Nilai Barang
                </h6>
                <h3 class="fw-bold">
                    Rp {{ number_format($totalNilai, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>
</div>

{{-- Alert Stok Minimum --}}
@if(isset($stokMinimum) && $stokMinimum->count() > 0)
    <div class="alert alert-danger shadow-sm">
        <i class="bi bi-exclamation-triangle"></i>
        <strong>Peringatan!</strong> Stok hampir habis:
        <ul class="mb-0 mt-2">
            @foreach($stokMinimum as $barang)
                <li>
                    {{ $barang->nama_barang }} (Sisa: {{ $barang->stok }})
                </li>
            @endforeach
        </ul>
    </div>
@endif

<p class="mb-3">
    <i class="bi bi-database"></i> 
    Total Data: <strong>{{ $barangs->total() }}</strong>
</p>

<div class="table-responsive">
<table class="table table-hover align-middle shadow-sm">
<thead>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Harga</th>
        <th width="150">Aksi</th>
    </tr>
</thead>
    <tbody>
    @forelse($barangs as $barang)
        <tr>
            <td>
                {{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}
            </td>

            <td class="fw-semibold">{{ $barang->nama_barang }}</td>

            <td>
                <span class="badge px-3 py-2 fs-6
                    @if($barang->kategori == 'Makanan') bg-primary
                    @elseif($barang->kategori == 'Minuman') bg-warning text-dark
                    @else bg-secondary
                    @endif">
                    {{ $barang->kategori }}
                </span>
            </td>

            <td>
                @if($barang->stok <= 5)
                    <span class="badge bg-danger px-3 py-2 fs-6">
                        {{ $barang->stok }}
                    </span>
                @else
                    <span class="badge bg-success px-3 py-2 fs-6">
                        {{ $barang->stok }}
                    </span>
                @endif
            </td>

            <td>
                Rp {{ number_format($barang->harga, 0, ',', '.') }}
            </td>

            <td>
                <a href="/barang/{{ $barang->id }}/edit"
                   class="btn btn-warning rounded-pill px-4 py-2 me-2 shadow-sm">
                   <i class="bi bi-pencil-square"></i> Edit
                </a>

                <form action="/barang/{{ $barang->id }}" method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-danger rounded-pill px-4 py-2 shadow-sm">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-muted">
                <i class="bi bi-exclamation-circle"></i> Data tidak ditemukan
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $barangs->links() }}
</div>

<hr class="my-5">

<h3 class="mb-3 fw-bold">
    <i class="bi bi-cart"></i> REKAP BARANG MASUK DAN KELUAR
</h3>

<div class="table-responsive">
<table class="table table-hover shadow-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>
@forelse($penjualans as $item)

<tr>
    <td>{{ $loop->iteration }}</td>

    <td>{{ $item->barang->nama_barang ?? '-' }}</td>

    <td>
        <span class="badge bg-danger">
            Barang Keluar
        </span>
    </td>

    <td>{{ $item->jumlah }}</td>

    <td>
        Rp {{ number_format($item->total_harga,0,',','.') }}
    </td>

    <td>
        {{ $item->created_at->format('d-m-Y') }}
    </td>
</tr>

@empty
<tr>
    <td colspan="6" class="text-center">
        Belum ada penjualan
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div class="col-md-6">
    <div class="card shadow border-0">
        <div class="card-body">
            <h6 class="text-muted">
                Total Pendapatan
            </h6>
            <h3 class="fw-bold">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </h3>
        </div>
    </div>
</div>

@endsection
