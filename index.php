<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Siswa Baru</title>
    <link rel="stylesheet" href="css/style.css">

 <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body{
    background:linear-gradient(135deg,#eef5ff,#dbe9ff);
    color:#333;

    min-height:100vh;
    display:flex;
    flex-direction:column;
}

.header{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:40px 20px;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
}

/*header*/
.header h1{
    font-size:42px;
    margin-bottom:12px;
}

.header h2{
    font-size:24px;
    margin-bottom:8px;
}

.header p{
    font-size:17px;
}

/* NAVBAR */
nav{
    background:#084298;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

nav ul{
    display:flex;
    justify-content:center;
    align-items:center;
    list-style:none;
}

nav ul li{
    margin:0 10px;
}

nav ul li a{
    display:block;
    padding:18px 30px;
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
    border-radius:8px;
}

nav ul li a:hover{
    background:#0d6efd;
}

/* CARD */
.container{

    flex:1;

    width:90%;

    max-width:760px;

    margin:55px auto;
}

.card{

    background:white;

    padding:50px;

    border-radius:18px;

    box-shadow:0 15px 35px rgba(0,0,0,.12);

    text-align:center;

}

.card h2{

    color:#222;

    font-size:48px;

    margin-bottom:25px;

}

.card p{

    max-width:600px;

    margin:18px auto;

    line-height:2;

    color:#555;

    font-size:18px;

}

/* FORM */
form{
    margin-top:25px;
    text-align:left;
}

label{
    display:block;
    margin-bottom:6px;
    margin-top:15px;
    font-weight:bold;
}

input[type=text],
input[type=password],
input[type=email],
input[type=date],
select,
textarea{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:.3s;
}

input:focus,
select:focus,
textarea:focus{
    border-color:#0d6efd;
    box-shadow:0 0 5px rgba(13,110,253,.4);
}

input[type=submit]{
    width:100%;
    margin-top:25px;
    background:#0d6efd;
    color:white;
    border:none;
    padding:13px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

input[type=submit]:hover{
    background:#084298;
    transform:translateY(-2px);
}

/* TOMBOL LINK */
.btn{
    display:inline-block;
    margin:15px 10px;
    padding:12px 30px;
    background:#0d6efd;
    color:white;
    text-decoration:none;
    border-radius:30px;
    font-weight:bold;
    transition:.3s;
}

.btn:hover{
    background:#084298;
    transform:translateY(-2px);
}

/* TABLE */
table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

table th{
    background:#0d6efd;
    color:white;
}

table th,
table td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

table tr:nth-child(even){
    background:#f8f9fa;
}

/* FOOTER */
footer{

    margin-top:auto;

    background:#084298;

    color:white;

    text-align:center;

    padding:22px;

}

/* RESPONSIVE */
@media(max-width:768px){

    .header h1{
        font-size:28px;
    }

    .header h2{
        font-size:18px;
    }

    nav ul{
        flex-direction:column;
    }

    nav ul li a{
        text-align:center;
        border-top:1px solid rgba(255,255,255,.2);
    }

    .card{
        padding:20px;
    }
}
</style>
</head>
<body>
    <div class="header">
    <h2>SMP Negeri 1 Pancasila</h2>
    <p>Sistem Informasi Penerimaan Siswa Baru Tahun Pelajaran 2026/2027</p>
</div>

<nav>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="buatAkun.php">Buat Akun</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</nav>

<div class="container">
    <div class="card">
        <h1>Selamat Datang</h1>
        <p>
            Silakan membuat akun terlebih dahulu apabila belum memiliki akun.
            Jika sudah memiliki akun, silakan login melalui menu di atas
            untuk melanjutkan proses pendaftaran.
        </p>
    </div>
</div>

<footer>
    © 2026 SMP Negeri 1 Pancasila | Sistem Penerimaan Siswa Baru
</footer>
</body>
</html>