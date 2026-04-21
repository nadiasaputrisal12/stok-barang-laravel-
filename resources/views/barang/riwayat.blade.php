<!DOCTYPE html>
<html>
<head>
<title>Riwayat Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
min-height: 100vh;
display:flex;
justify-content:center;
align-items:center;
background: linear-gradient(-45deg,#60a5fa,#93c5fd,#f9a8d4,#f472b6);
background-size:400% 400%;
animation: gradientMove 12s ease infinite;
position:relative;
flex-direction:column;
align-items:stretch;
padding:40px;
overflow:auto;
}

body > div, form, table, .mt-3{
max-width:1100px;
width:100%;
margin-left:auto;
margin-right:auto;
}

@keyframes gradientMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.table{
width:100%;
text-align:center;
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.table thead th{
background: linear-gradient(135deg, #ff9a9e, #89f7fe);
color:white;
font-weight:700;
padding:14px;
}

.table tbody td{
padding:12px;
}
</style>
</head>

<body>

<div class="d-flex justify-content-between align-items-center mb-3">
<h3>Riwayat Penjualan</h3>
<a href="/kasir/dashboard" class="btn btn-outline-dark">Back</a>
</div>

<form method="GET" action="{{ route('barang.riwayat') }}" class="row g-3 mb-4">

<div class="col-md-4">
<label>Tanggal Awal</label>
<input type="date" name="tanggal_awal"
value="{{ request('tanggal_awal') }}"
class="form-control">
</div>

<div class="col-md-4">
<label>Tanggal Akhir</label>
<input type="date" name="tanggal_akhir"
value="{{ request('tanggal_akhir') }}"
class="form-control">
</div>

<div class="col-md-4 align-self-end">
<button type="submit" class="btn btn-primary">Filter</button>
<a href="{{ route('barang.riwayat') }}" class="btn btn-secondary">Reset</a>
</div>

</form>

<table class="table table-bordered">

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

@forelse($riwayat as $item)

<tr>
    <td>{{ $loop->iteration }}</td>

    <td>{{ $item->nama }}</td>

    <td>
        @if($item->jenis == 'masuk')
            <span class="badge bg-success">Barang Masuk</span>
        @else
            <span class="badge bg-danger">Barang Keluar</span>
        @endif
    </td>

    <td>{{ $item->jumlah }}</td>

    <td>
        Rp {{ number_format($item->harga, 0, ',', '.') }}
    </td>

    <td>
        {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') : '-' }}
    </td>
</tr>

@empty
<tr>
    <td colspan="6" class="text-center">Tidak ada data</td>
</tr>
@endforelse

</tbody>

</table>

<div class="mt-3">

<hr>

<h5>Rekap Penjualan Per Hari</h5>

<table class="table table-bordered">

<thead>
<tr>
<th>Tanggal</th>
<th>Total Pendapatan</th>
</tr>
</thead>

<tbody>

@forelse($rekapHarian as $r)

<tr>
<td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}</td>
<td>Rp {{ number_format($r->total, 0, ',', '.') }}</td>
</tr>

@empty
<tr>
<td colspan="2" class="text-center">Tidak ada data</td>
</tr>
@endforelse

</tbody>

</table>

<h5 class="mt-3">
Total Pendapatan:
<strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
</h5>

</div>

</body>
</html>