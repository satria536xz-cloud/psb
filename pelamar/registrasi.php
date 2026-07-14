<?php 
//set session
session_start();
require "../fungsi.php";

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
}else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    }

// TAMBAHKAN DI SINI
if(isset($_POST['tbl_registrasi'])){

    $_POST['username'] = $_SESSION['username'];

    if(registrasi($_POST) > 0){

        registrasiWali($_POST);

        echo "<script>
            alert('Registrasi berhasil');
            document.location.href='index.php';
        </script>";

    }else{

        echo "<script>
            alert('Registrasi gagal');
        </script>";

    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa Baru</title>

    <style>
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}

body{
    background:linear-gradient(135deg,#eef5ff,#dbe9ff);
    color:#333;
}

/*========================
        HEADER
=========================*/

h1{

    background:#0d6efd;

    color:#fff;

    text-align:center;

    padding:30px;

    font-size:38px;

    box-shadow:0 5px 15px rgba(0,0,0,.15);

}

/*========================
      SELAMAT DATANG
=========================*/

body>strong{

    color:#0d6efd;

}

body{

    line-height:1.6;

}

body>div:first-of-type{

    width:95%;

    margin:15px auto;

}

/*========================
        NAVBAR
=========================*/

ul{

    list-style:none;

    display:flex;

    justify-content:center;

    background:#084298;

    border-radius:10px;

    overflow:hidden;

    box-shadow:0 5px 15px rgba(0,0,0,.15);

}

ul li a{

    display:block;

    color:white;

    text-decoration:none;

    padding:16px 28px;

    font-weight:bold;

    transition:.3s;

}

ul li a:hover{

    background:#0d6efd;

}

/*========================
      CONTAINER FORM
=========================*/

form{

    max-width:1100px;

    margin:30px auto;

    background:white;

    padding:30px;

    border-radius:15px;

    box-shadow:0 12px 30px rgba(0,0,0,.15);

}

/*========================
      GRID
=========================*/

.form-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:35px;

}

/*========================
      KOLOM
=========================*/

.form-kiri,
.form-kanan{

    width:100%;

}

.form-kanan{

    border-left:2px solid #e5e5e5;

    padding-left:30px;

}

/*========================
        SUB JUDUL
=========================*/

h3{

    color:#0d6efd;

    margin-bottom:20px;

    padding-bottom:8px;

    border-bottom:2px solid #ddd;

}

/*========================
        LABEL
=========================*/

label{

    display:block;

    margin-top:14px;

    margin-bottom:6px;

    font-weight:600;

}

/*========================
        INPUT
=========================*/

input[type=text],
input[type=date],
select,
textarea{

    width:100%;

    padding:11px 14px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:14px;

    transition:.3s;

}

textarea{

    height:100px;

    resize:vertical;

}

input:focus,
textarea:focus,
select:focus{

    outline:none;

    border-color:#0d6efd;

    box-shadow:0 0 8px rgba(13,110,253,.2);

}

/*========================
      RADIO BUTTON
=========================*/

input[type=radio]{

    width:auto;

    margin-right:5px;

    margin-top:15px;

}

label[for="Laki-laki"],
label[for="Perempuan"]{

    display:inline;

    margin-right:20px;

    font-weight:500;

}

/*========================
      BUTTON
=========================*/

input[type=submit]{

    display:block;

    width:280px;

    margin:35px auto 0;

    padding:14px;

    border:none;

    border-radius:10px;

    background:#0d6efd;

    color:white;

    font-size:16px;

    font-weight:bold;

    cursor:pointer;

    transition:.3s;

}

input[type=submit]:hover{

    background:#084298;

    transform:translateY(-2px);

}

/*========================
        HR
=========================*/

hr{

    border:none;

    border-top:1px solid #ddd;

    margin:25px 0;

}

/*========================
      PARAGRAF
=========================*/

p{

    text-align:center;

    color:#555;

    margin-bottom:25px;

    font-size:18px;

}

/*========================
      RESPONSIVE
=========================*/

@media(max-width:900px){

.form-grid{

    grid-template-columns:1fr;

}

.form-kanan{

    border-left:none;

    padding-left:0;

    margin-top:30px;

}

ul{

    flex-direction:column;

}

ul li a{

    text-align:center;

}

form{

    width:95%;

    padding:20px;

}

h1{

    font-size:30px;

}

}
    </style>
</head>
<body>
    <h1>Formulir Pendaftaran Siswa Baru</h1>

    <?php 
    echo "Selamat Datang <strong>" . $_SESSION['username'] . "</strong>";
    ?>
    <div>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="#">Registrasi</a></li>
            <li><a href="dokumen.php">Dokumen</a></li>
            <li><a href="kelulusan.php">Kelulusan</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div>
        <hr>
        <p>Silahkan isi biodata anda!!</p>
        <?php 
            $username = $_SESSION['username'];
            //var_dump(cekRegistrasi($username));
            if(cekRegistrasi($username) == 0):
           
        ?>
        <form action="" method="POST">
            <div class="form-grid">
                <div class="form-kiri">

            <label for="namaDepan">Nama Depan</label>
            <input type="text" name="namaDepan" id="namaDepan">

            <label for="namaBelakang">Nama Belakang</label>
            <input type="text" name="namaBelakang" id="namaBelakang"> <br><br>

            <label for="tempatLahir">Tempat Lahir</label>
            <input type="text" name="tempatLahir" id="tempatLahir"> <br><br>

            <label for="tglLahir">Tanggal Lahir</label>
            <input type="date" name="tglLahir" id="tglLahir"> <br><br>

            <label for="jenisKelamin">Jenis Kelamin</label>
            <input type="radio" name="jenisKelamin" id="Laki-laki" value="Laki-laki">
            <label for="Laki-laki">Laki-laki</label>
            <input type="radio" name="jenisKelamin" id="Perempuan" value="Perempuan">
            <label for="Perempuan">Perempuan</label> <br><br>

            <label for="nisn">NISN</label>
            <input type="text" name="nisn" id="nisn" maxlength="10"> <br><br>

            <label for="agama">Agama</label>
            <select name="agama" id="agama">
                <option value="">Pilih salah Satu</option>
                <option value="Islam">Islam</option>
                <option value="Hindu">Hindu</option>
                <option value="Protestan">Protestan</option>
                <option value="Katholik">Katholik</option>
                <option value="Budha">Budha</option>
            </select> <br><br>

            <label for="asalSekolah">Asal Sekolah</label>
            <input type="text" name="sekolahAsal" id="asalSekolah"> <br><br>

            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat"></textarea> <br><br>

            <label for="telpon">Telpon/WA</label>
            <input type="text" name="telpon" id="telpon">

                </div>

            <div class="form-kanan">
            <h3>Data Orang Tua / Wali</h3>

            <label>Nama Ayah</label>
            <input type="text" name="namaAyah">
            <br><br>

            <label>Pekerjaan Ayah</label>
            <input type="text" name="pekerjaanAyah">
            <br><br>

            <label>Penghasilan Ayah</label>
            <input type="text" name="penghasilanAyah">
            <br><br>

            <label>Nama Ibu</label>
            <input type="text" name="namaIbu">
            <br><br>

            <label>Pekerjaan Ibu</label>
            <input type="text" name="pekerjaanIbu">
            <br><br>

            <label>Penghasilan Ibu</label>
            <input type="text" name="penghasilanIbu">
            <br><br>

            <label>Telpon Orang Tua / Wali</label>
            <input type="text" name="telponWali">
            <br><br>
        </div>
            </div>
            <input type="submit" name="tbl_registrasi" value="Registrasi">
            

        </form>
        
        <?php 
            else:
                echo "Anda sudah mengisi formulir";
            
            endif;
        ?>
            
    
    </div>
    
    
</body>
</html>