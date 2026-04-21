<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        /* =========================
           BACKGROUND (SAMA ADMIN)
        ========================= */
        body{
            min-height:100vh;
            padding:30px;
            background: #FFF8F0; /* cream */
        }

        /* =========================
           HEADER
        ========================= */
        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .header h2{
            font-size:26px;
            color:#4B3A2F;
        }

        /* =========================
           LOGOUT BUTTON
        ========================= */
        .logout{
            background:#6B4F3A;
            color:white;
            padding:10px 18px;
            border-radius:10px;
            text-decoration:none;
        }

        .logout:hover{
            background:#6B4F3A;
        }

        /* =========================
           CARD
        ========================= */
        .cards{
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            background:#F5EDE4; /* beige */
            padding:25px;
            border-radius:15px;
            border:1px solid #D6C2A8;
        }

        .card h3{
            color:#5C4033;
            margin-bottom:10px;
        }

        .card p{
            font-size:24px;
            font-weight:bold;
            color:#4B3A2F;
        }

        /* =========================
           BUTTON
        ========================= */
        .actions{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
        }

        .btn{
            flex:1;
            text-align:center;
            padding:16px;
            border-radius:25px;
            text-decoration:none;
            font-weight:600;

            background:#EADBC8;
            color:#5C4033;

            border:none;
        }

        /* NO EFFECT */
        .btn:hover,
        .btn:focus{
            background:#EADBC8;
        }

        /* EFEK TEKAN */
        .btn:active{
            transform: scale(0.97);
            background:#D6C2A8;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.15);
        }

    </style>
</head>
<body>

<div class="header">
    <h2>Halo, {{ session('user_name') }} 👋</h2>
    <a href="/logout" class="logout">Logout</a>
</div>

<div class="cards">
    <div class="card">
        <h3>Total Transaksi Hari Ini</h3>
        <p>{{ $totalTransaksi }}</p>
    </div>

    <div class="card">
        <h3>Total Penjualan Hari Ini</h3>
        <p>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
    </div>
</div>

<div class="actions">
    <a href="/transaksi" class="btn">Mulai Transaksi</a>
    <a href="/penjualan" class="btn">Riwayat Penjualan</a>
</div>

</body>
</html>