<?php 
//setel session
session_start();

if(isset($_SESSION['login'])){
    if($_SESSION['peran'] == 'panitia'){
        header("location: panitia/index.php");
    }else{
        header("location: pelamar/index.php");
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PSB</title>
    <link rel="stylesheet" href="css/style.css">
<style>
/*==================================================
                GOOGLE FONT
==================================================*/
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

/*==================================================
                RESET
==================================================*/

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    min-height:100vh;
    display:flex;
    flex-direction:column;
    background:#eef5ff;
    color:#333;
}

/*==================================================
                HEADER
==================================================*/

.header{

    background:linear-gradient(135deg,#0d6efd,#0b5ed7);

    color:white;

    text-align:center;

    padding:35px 20px;

    box-shadow:0 5px 15px rgba(0,0,0,.15);

}

.header h1{

    font-size:25px;

    margin-bottom:10px;

    font-weight:700;

}

.header h2{

    font-size:20px;

    font-weight:500;

    margin-bottom:8px;

}

.header p{

    font-size:10px;

    opacity:.95;

}

/*==================================================
                NAVBAR
==================================================*/

nav{

    background:#084298;

    box-shadow:0 3px 10px rgba(0,0,0,.15);

}

nav ul{

    list-style:none;

    display:flex;

    justify-content:center;

    align-items:center;

}

nav ul li{

    margin:0 12px;

}

nav ul li a{

    display:block;

    padding:16px 25px;

    color:white;

    text-decoration:none;

    font-weight:600;

    transition:.3s;

    border-radius:8px;

}

nav ul li a:hover{

    background: #0d6efd;

}

/*==================================================
                CONTAINER
==================================================*/

.container{

    flex:1;

    width:90%;

    max-width:760px;

    margin:30px auto;

    display:flex;

    justify-content:center;

    align-items:center;

}

/*==================================================
                CARD
==================================================*/

.card{

    width: 50%;
    max-width:500px;

    background:#fff;

    border-radius:15px;

    padding:30px 35px;

    box-shadow:0 10px 25px rgba(0,0,0,.12);

    text-align:center;
}

.card h2{

    font-size:28px;

    margin-bottom:10px;
}

.card p{

    font-size:15px;

    line-height:1.6;

    margin-bottom:20px;

}

/*==================================================
                ICON
==================================================*/

.icon{

    width:85px;

    height:85px;

    margin:0 auto 25px;

    background:#eaf3ff;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:42px;

    color:#0d6efd;

}
/*==================================================
                FORM
==================================================*/

label{

    margin-top:12px;

    margin-bottom:5px;

}

input[type=text],
input[type=password],
input[type=email]{

    padding:11px;
}

label{

    display:block;

    margin-top:18px;

    margin-bottom:8px;

    font-weight:600;

    color:#333;

}

input[type=text],
input[type=password],
input[type=email],
input[type=date],
input[type=number],
select,
textarea{

    width:100%;

    padding:14px 16px;

    border:1px solid #d6d6d6;

    border-radius:10px;

    font-size:15px;

    outline:none;

    transition:.3s;

    background:#fff;

}

textarea{

    resize:vertical;

    min-height:120px;

}

input:focus,
select:focus,
textarea:focus{

    border-color:#0d6efd;

    box-shadow:0 0 8px rgba(13,110,253,.25);

}

/*==================================================
                BUTTON
==================================================*/

input[type=submit],
button,
.btn{

    display:inline-block;

    width:100%;

    margin-top:28px;

    padding:14px;

    background:#0d6efd;

    color:white;

    border:none;

    border-radius:10px;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

    text-decoration:none;

    text-align:center;

}

input[type=submit]:hover,
button:hover,
.btn:hover{

    background:#084298;

    transform:translateY(-2px);

}

/*==================================================
                LINK
==================================================*/

.link{

    margin-top:20px;

    text-align:center;

}

.link a{

    color:#0d6efd;

    text-decoration:none;

    font-weight:600;

}

.link a:hover{

    text-decoration:underline;

}

/*==================================================
                GARIS
==================================================*/

hr{

    border:none;

    height:2px;

    background:#e7e7e7;

    margin:25px 0;

}

/*==================================================
                TABLE
==================================================*/

table{

    width:100%;

    border-collapse:collapse;

    margin-top:25px;

    background:white;

    border-radius:12px;

    overflow:hidden;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

}

table th{

    background:#0d6efd;

    color:white;

    padding:15px;

}

table td{

    padding:14px;

    border-bottom:1px solid #eee;

    text-align:center;

}

table tr:nth-child(even){

    background:#f8fbff;

}

table tr:hover{

    background:#edf5ff;

}

/*==================================================
                ALERT
==================================================*/

.success{

    background:#d1f7dc;

    color:#116530;

    padding:15px;

    border-radius:10px;

    margin-bottom:20px;

}

.error{

    background:#ffe1e1;

    color:#a60000;

    padding:15px;

    border-radius:10px;

    margin-bottom:20px;

}

.warning{

    background:#fff3cd;

    color:#856404;

    padding:15px;

    border-radius:10px;

    margin-bottom:20px;

}

/*==================================================
                CARD TITLE
==================================================*/

.card-title{

    font-size:30px;

    color:#0d6efd;

    font-weight:700;

    margin-bottom:10px;

}

.card-subtitle{

    color:#666;

    margin-bottom:25px;

    line-height:1.8;

}
/*==================================================
                FOOTER
==================================================*/

footer{

    margin-top:auto;

    background:#084298;

    color:white;

    text-align:center;

    padding:20px;

    font-size:15px;

}

/*==================================================
                DASHBOARD
==================================================*/

.dashboard{

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));

    gap:20px;

    margin-top:30px;

}

.dashboard-card{

    background:white;

    border-radius:15px;

    padding:25px;

    text-align:center;

    box-shadow:0 8px 20px rgba(0,0,0,.10);

    transition:.3s;

}

.dashboard-card:hover{

    transform:translateY(-6px);

    box-shadow:0 12px 30px rgba(0,0,0,.15);

}

.dashboard-card i{

    font-size:40px;

    color:#0d6efd;

    margin-bottom:15px;

}

.dashboard-card h3{

    margin-bottom:10px;

    color:#0d6efd;

}

.dashboard-card p{

    color:#666;

}

/*==================================================
                INFO BOX
==================================================*/

.info-box{

    display:flex;

    justify-content:space-between;

    align-items:center;

    background:#ffffff;

    padding:20px;

    border-radius:15px;

    margin-bottom:20px;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.info-box h4{

    color:#555;

}

.info-box span{

    font-size:28px;

    font-weight:bold;

    color:#0d6efd;

}

/*==================================================
                BADGE
==================================================*/

.badge{

    display:inline-block;

    padding:6px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:600;

    color:white;

}

.badge-success{

    background:#198754;

}

.badge-warning{

    background:#ffc107;

    color:#333;

}

.badge-danger{

    background:#dc3545;

}

/*==================================================
                ANIMATION
==================================================*/

@keyframes fadeUp{

    from{

        opacity:0;

        transform:translateY(30px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

.card{

    animation:fadeUp .6s ease;

}

.dashboard-card{

    animation:fadeUp .8s ease;

}

/*==================================================
                SCROLLBAR
==================================================*/

::-webkit-scrollbar{

    width:10px;

}

::-webkit-scrollbar-track{

    background:#dbe9ff;

}

::-webkit-scrollbar-thumb{

    background:#0d6efd;

    border-radius:20px;

}

::-webkit-scrollbar-thumb:hover{

    background:#084298;

}

/*==================================================
                RESPONSIVE
==================================================*/

@media(max-width:768px){

.header h1{

    font-size:30px;

}

.header h2{

    font-size:20px;

}

.header p{

    font-size:15px;

}

nav ul{

    flex-direction:column;

}

nav ul li{

    width:100%;

}

nav ul li a{

    text-align:center;

    padding:15px;

}

.container{

    width:95%;

}

.card{

    padding:30px 20px;

}

.card h2{

    font-size:28px;

}

.card p{

    font-size:15px;

}

.dashboard{

    grid-template-columns:1fr;

}

.info-box{

    flex-direction:column;

    gap:10px;

    text-align:center;

}

table{

    display:block;

    overflow-x:auto;

}

}

/*==================================================
                HOVER
==================================================*/

.card{

    transition:.3s;

}

.card:hover{

    transform:translateY(-4px);

    box-shadow:0 18px 35px rgba(0,0,0,.15);

}

.icon{

    transition:.3s;

}

.card:hover .icon{

    transform:scale(1.1);

}

/*==================================================
                COPYRIGHT
==================================================*/

.copy{

    color:#dbe9ff;

    font-size:14px;

}
    </style>
</head>
<body>
    <?php 
    //apakah tombol login diklik atau tidak
    require "fungsi.php";

    if(isset($_POST['login'])){
        if(login($_POST) == 1){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $_POST['username'];
            $_SESSION['peran'] = 'pelamar';
            echo "<script>
                alert('Login Berhasil!!!');
                document.location.href='pelamar/index.php';
                </script>";
            
        }else if(login($_POST) == 2){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $_POST['username'];
            $_SESSION['peran'] = 'panitia';
            echo "<script>
                alert('Login Berhasil!!!');
                document.location.href='panitia/index.php';
                </script>";

        }else if(login($_POST) == -1){
            echo "<script>
                alert('username tidak terdaftar');
                </script>";
        }else{
            echo "<script>
                alert('Password anda salah!!!');
                </script>";
        }
    }
    ?>

    <body>
    <!-- HEADER -->
    <div class="header">
        <h1>SMP Negeri 1 Pancasila</h1>
        <p>Sistem Informasi Penerimaan Siswa Baru Tahun Pelajaran 2026/2027</p>
    </div>

    <!-- NAVBAR -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="buatAkun.php">Buat Akun</a></li>
            <li><a href="#">Login</a></li>
        </ul>
    </nav>

    <!-- ISI -->
    <div class="container">

        <div class="card login-card">

            <h2>Login</h2>

            <form action="" method="POST">

                <label>Username</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <input type="submit" name="login" value="Login">

            </form>

            <div class="link">
                Belum punya akun?
                <a href="buatAkun.php">Buat Akun</a>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        © 2026 SMP Negeri 1 Pancasila | Sistem Penerimaan Siswa Baru
    </footer>
</body>
</html>