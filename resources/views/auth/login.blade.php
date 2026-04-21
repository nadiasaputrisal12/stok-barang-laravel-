<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f1f5f9;
}

.card{
    width:360px;
    padding:35px;
    border-radius:16px;
    background:#ffffff;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid #e2e8f0;
}

.title{
    text-align:center;
    margin-bottom:25px;
}

.title h2{
    color:#1e293b;
}

input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    margin-bottom:16px;
    background:#f8fafc;
    transition:0.2s;
}

input:focus{
    outline:none;
    border-color:#3b82f6;
    box-shadow:0 0 0 2px rgba(59,130,246,0.2);
}

.password-box{
    position:relative;
}

.password-box input{
    padding-right:40px;
}

.eye{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    width:20px;
    height:20px;
    fill:#64748b;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#3b82f6;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#2563eb;
}

.bottom{
    text-align:center;
    margin-top:15px;
    font-size:14px;
    color:#64748b;
}

.bottom a{
    color:#3b82f6;
    font-weight:600;
    text-decoration:none;
}

.error{
    color:#dc2626;
    font-size:13px;
    margin-bottom:10px;
    text-align:center;
}
</style>
</head>
<body>

<div class="card">
    <div class="title">
        <h2>Selamat Datang</h2>
    </div>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email" placeholder="Email" required>

        <div class="password-box">
            <input type="password" id="password" name="password" placeholder="Password" required>

            <svg id="eyeIcon" class="eye" onclick="togglePassword()" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path id="eyePath" d="M12 4.5C7.305 4.5 3.135 7.364 1 12c2.135 4.636 6.305 7.5 11 7.5s8.865-2.864 11-7.5c-2.135-4.636-6.305-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-9a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z"/>
            </svg>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="bottom">
        Belum punya akun? <a href="/register">Daftar</a>
    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const eyePath = document.getElementById("eyePath");

    if (password.type === "password") {
        password.type = "text";
        eyePath.setAttribute("d", "M2 2l20 20M12 5c5 0 9 3.5 10 7-1 3-3 5-6 6M9 9a3 3 0 0 0 4 4");
    } else {
        password.type = "password";
        eyePath.setAttribute("d", "M12 4.5C7.305 4.5 3.135 7.364 1 12c2.135 4.636 6.305 7.5 11 7.5s8.865-2.864 11-7.5c-2.135-4.636-6.305-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-9a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z");
    }
}
</script>

</body>
</html>