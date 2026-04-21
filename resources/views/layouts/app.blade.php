<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
/* =========================
   BACKGROUND (CREAM)
========================= */
body{
    min-height:100vh;
    background: #FFF8F0; /* cream */
}

/* =========================
   WRAPPER (CREAM)
========================= */
.glass-wrapper{
    background: #FFF8F0;
    border-radius: 20px;
    padding: 40px;
    box-shadow: none;
}

/* =========================
   NAVBAR
========================= */
.navbar{
    background: #EADBC8 !important;
}

.navbar-brand{
    color: #6B4F3A !important;
}

/* =========================
   CARD (LEBIH TEGAS & RAPI)
========================= */
.card{
    border-radius: 15px;
    background: #E2CFB4; /* lebih gelap dari sebelumnya */
    border: 1px solid #D6C2A8; /* garis tipis biar jelas */
    padding: 20px;
}

/* =========================
   TABLE (BEIGE - KONTRAS)
========================= */
.table{
    border-radius: 10px;
    overflow: hidden;
    background: #F5EDE4; /* lebih terang dari card */
}

.table thead{
    background: #EADBC8;
    color: #5C4033;
}

.table td{
    padding: 15px;
    border: 1px solid #D6C2A8;
    color: #4B3A2F;
}

/* selang-seling */
.table tbody tr:nth-child(even){
    background: #EFE3D3;
}

/* =========================
   BUTTON (CREAM)
========================= */
.btn{
    background: #EADBC8 !important;
    color: #5C4033 !important;
    border-radius: 25px;
    border: none;
    font-weight: 500;
}

/* MATIKAN SEMUA EFEK */
.btn:hover,
.btn:focus,
/* =========================
   BUTTON ACTIVE (EFEK TEKAN)
========================= */
.btn:active{
    transform: scale(0.97); /* sedikit mengecil */
    background: #D6C2A8 !important; /* sedikit lebih gelap dari cream */
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.15); /* efek ditekan */
}

/* =========================
   BADGE
========================= */
.badge{
    background: #EADBC8 !important;
    color: #5C4033;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
}

//* =========================
   FORM (LEBIH SOFT & NYATU)
========================= */
.form-control{
    border-radius: 10px;
    padding: 10px;
    background: #F5EDE4; /* beige lembut */
    border: 1px solid #D6C2A8;
    color: #4B3A2F;
}

/* saat diklik (biar ada respon halus) */
.form-control:focus{
    background: #F5EDE4;
    border-color: #C2A98A;
    box-shadow: none;
}
.form-control::placeholder{
    color: #9C8A76;
}

/* =========================
   JUDUL
========================= */
h3, h4 {
    font-weight: 600;
    color: #4B3A2F;
}
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/barang">TOKOH KELONTONG</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="glass-wrapper">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>