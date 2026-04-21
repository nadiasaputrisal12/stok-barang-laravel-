<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>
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
            overflow:hidden;
            position:relative;
}
@keyframes gradientMove{
            0%{background-position:0% 50%;}
            50%{background-position:100% 50%;}
            100%{background-position:0% 50%;}
        }

        .circle{
            position:absolute;
            border-radius:50%;
            filter:blur(120px);
            opacity:0.5;
            animation: float 8s ease-in-out infinite;
        }

        .circle1{
            width:350px;
            height:350px;
            background:#ffffff;
            top:-100px;
            left:-100px;
        }

        .circle2{
            width:400px;
            height:400px;
            background:#ffffff;
            bottom:-120px;
            right:-120px;
            animation-delay:2s;
        }

        @keyframes float{
            0%,100%{transform:translateY(0px);}
            50%{transform:translateY(40px);}
        }

        .grid{
            position:absolute;
            width:100%;
            height:100%;
            background-image: linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size:40px 40px;
            pointer-events:none;
        }

        .card-custom {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 20px;

   

        @keyframes floatCard{
            0%,100%{transform: translateY(0px);}
            50%{transform: translateY(-15px);}
        }

        .title{
            text-align:center;
            margin-bottom:25px;
        }

        .title h2{
            background: linear-gradient(90deg,#3b82f6,#ec4899);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        input{
            width:100%;
            padding:14px;
            border-radius:14px;
            border:none;
            margin-bottom:18px;
            background:rgba(255,255,255,0.85);
            transition:0.3s;
        }

        input:focus{
            outline:none;
            transform:scale(1.02);
            box-shadow:0 0 0 3px rgba(236,72,153,0.4);
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background:linear-gradient(90deg,#3b82f6,#ec4899);
            color:white;
            font-weight:bold;
            cursor:pointer;
            position:relative;
            overflow:hidden;
            transition:0.3s;
        }

        button::after{
            content:'';
            position:absolute;
            top:0;
            left:-100%;
            width:100%;
            height:100%;
            background:rgba(255,255,255,0.4);
            transform:skewX(-20deg);
            transition:0.5s;
        }

        button:hover::after{
            left:120%;
        }

        button:hover{
            transform:scale(1.05);
        }

        .bottom{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .bottom a{
            color:#2563eb;
            font-weight:bold;
            text-decoration:none;
        }
        .card-custom {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 20px;
        }
        

        .btn-beli {
            background: linear-gradient(135deg, #ff9a9e, #89f7fe);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-beli:hover {
            transform: scale(1.08);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            opacity: 0.9;
        }

        .table thead {
    background: linear-gradient(135deg, #ff9a9e, #89f7fe);
    color: white;
}

.table thead th {
    background: linear-gradient(135deg, #ff9a9e, #89f7fe);
    color: white;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: 1px solid rgba(255,255,255,0.4);
}
.table {
    border-radius: 15px;
    overflow: auto;
}

.table-wrapper {
    max-height: 400px; /* tinggi area */
    overflow-y: auto;
    border-radius: 15px;
}

.table td {
    border: 1px solid rgba(0,0,0,0.08) !important;
}

.table thead:hover {
    filter: brightness(1.05);
}
.table tbody tr {
background: linear-gradient(135deg, rgba(255,154,158,0.25), rgba(137,247,254,0.25));
transition: all 0.3s ease;
}
.table tbody td {
    font-weight: 500;
    color: #1f2937;
}

.table tbody td:first-child {
    font-weight: 600;
    color: #ec4899; 
}

.table tbody td:nth-child(2) {
    font-weight: 600;
    color: #3b82f6; 
}

.table tbody td:nth-child(3) {
    font-weight: 600;
    color: #0ea5e9; 
}
.table tbody tr:hover td {
    background: linear-gradient(135deg, rgba(255,154,158,0.4), rgba(137,247,254,0.4)) !important;
}

.table tbody tr:hover {
    background: linear-gradient(135deg, rgba(255,154,158,0.4), rgba(137,247,254,0.4));
}

        h3 {
            font-weight: 700;
            color: black;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card-custom">
        <a href="/kasir/dashboard" class="btn btn-secondary mb-3 rounded-pill shadow-sm">
    <i class="bi bi-arrow-left">back</i>
</a>
        <h3 class="mb-4 text-center">Halaman Transaksi</h3>
        <div class="table-wrapper">
        <table class="table"></table>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Beli</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangs as $barang)
                <tr>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>
                        <form action="/barang/{{ $barang->id }}/beli" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="number" name="jumlah_beli" min="1" required class="form-control" style="width:100px;">
                            <button type="submit" class="btn btn-beli">Beli</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>