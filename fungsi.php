<?php 
//fungsi koneksi ke database
$host = "localhost";
$username = "root";
$password = "";
$dbname = "db_siswa";

$koneksi = mysqli_connect($host, $username, $password, $dbname);

//fungsi membuat akun
function buatAkun($data){
    global $koneksi;
    $username = strtolower(stripslashes($data['username']));
    $password = mysqli_real_escape_string($koneksi, $data['password']);
    $email = strtolower(stripslashes($data['email']));
    $peran = "pelamar";
    //cek apakah pengguna sudah ada akun/belum (duplikasi akun)
    $queryCekUser = "SELECT username FROM tbl_user WHERE username = '$username'";
    $hasilCek = mysqli_query($koneksi,$queryCekUser);

    //jika pengguna belum terdaftar
    if(mysqli_num_rows($hasilCek) != 0){
        return -1;
    }else{
    //enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
    //masukkan data ke database
    $queryInsert = "INSERT INTO tbl_user (username, password, email, peran) VALUES ('$username', '$password', '$email', '$peran')";
    mysqli_query($koneksi, $queryInsert);
    $hasilBuatAkun = mysqli_affected_rows($koneksi);//0 atau 1
    
    return $hasilBuatAkun;
    }
}

function login($akun){
    global $koneksi;
    $username = mysqli_real_escape_string($koneksi, $akun['username']);
    $password = mysqli_real_escape_string($koneksi, $akun['password']);

    //cek username 
    $cekLoginUser = "SELECT username, password, peran FROM tbl_user WHERE username = '$username'";
    $hasilCekLoginUser = mysqli_query($koneksi, $cekLoginUser);

    if(mysqli_num_rows($hasilCekLoginUser) != 1){ 
        return -1; //usernamenya salah
    }else{
        //cek password
        $cekPassword = mysqli_fetch_assoc($hasilCekLoginUser);  
        if(password_verify($password, $cekPassword['password'])){
            if ($cekPassword ['peran'] == "pelamar"){
            return 1; 
            }
        else return 2;
        }else{
            return 0; //username benar, password salah
        }
    }
}

//fungsi cek registasi 
function cekRegistrasi($username){
    global $koneksi;
    $username = $username;
    //cek username sudah isi form atau tidak
    $queryCekRegistrasi = "SELECT username FROM tbl_registrasi WHERE username = '$username'";
    $hasilCekRegistrasi = mysqli_query($koneksi, $queryCekRegistrasi);

    if(mysqli_num_rows($hasilCekRegistrasi) != 0){
        return 1;
    }else{
        return 0;
    }

}

//fungsi registrasi
function registrasi($dtregistrasi){
    global $koneksi;
    $username = $dtregistrasi['username'];
    $namaDepan = mysqli_real_escape_string($koneksi, $dtregistrasi['namaDepan']);
    $namaBelakang = mysqli_real_escape_string($koneksi, $dtregistrasi['namaBelakang']);
    $tempatLahir = mysqli_real_escape_string($koneksi, $dtregistrasi['tempatLahir']);
    $tglLahir = mysqli_real_escape_string($koneksi, $dtregistrasi['tglLahir']);
    $jenisKelamin = mysqli_real_escape_string($koneksi, $dtregistrasi['jenisKelamin']);
    $nisn = mysqli_real_escape_string($koneksi, $dtregistrasi['nisn']);
    $agama = mysqli_real_escape_string($koneksi, $dtregistrasi['agama']);
    $sekolahAsal = mysqli_real_escape_string($koneksi, $dtregistrasi['sekolahAsal']);
    $alamat = mysqli_real_escape_string($koneksi, $dtregistrasi['alamat']);
    $telpon = mysqli_real_escape_string($koneksi, $dtregistrasi['telpon']);

    //masukkan data ke database
    $queryRegistrasi = "INSERT INTO tbl_registrasi (username, namaDepan, namaBelakang, tempatLahir, tgl_lahir, jenisKelamin, nisn, agama, sekolahAsal, alamat, telpon)
                        VALUES ('$username','$namaDepan', '$namaBelakang', '$tempatLahir', '$tglLahir', '$jenisKelamin', '$nisn', '$agama', '$sekolahAsal', '$alamat', '$telpon')";
                        mysqli_query($koneksi, $queryRegistrasi);
    $hasilRegistrasi = mysqli_affected_rows($koneksi);

    if($hasilRegistrasi == 1){
        return  1;
    }else{
        return 0;
    }
                    
}

//fungsi registrasiWali
function registrasiWali($data){
    global $koneksi;

    $username = $_SESSION['username'];

    $namaAyah = mysqli_real_escape_string($koneksi,$data['namaAyah']);
    $pekerjaanAyah = mysqli_real_escape_string($koneksi,$data['pekerjaanAyah']);
    $penghasilanAyah = mysqli_real_escape_string($koneksi,$data['penghasilanAyah']);

    $namaIbu = mysqli_real_escape_string($koneksi,$data['namaIbu']);
    $pekerjaanIbu = mysqli_real_escape_string($koneksi,$data['pekerjaanIbu']);
    $penghasilanIbu = mysqli_real_escape_string($koneksi,$data['penghasilanIbu']);

    $telponWali = mysqli_real_escape_string($koneksi,$data['telponWali']);

    $query = "INSERT INTO tbl_wali
    (username,namaAyah,pekerjaanAyah,penghasilanAyah,namaIbu,pekerjaanIbu,penghasilanIbu,telponWali)
    VALUES
    ('$username','$namaAyah','$pekerjaanAyah','$penghasilanAyah','$namaIbu','$pekerjaanIbu','$penghasilanIbu','$telponWali')";

    mysqli_query($koneksi,$query);

    return mysqli_affected_rows($koneksi);
}