<?php
//fungsi untuk menghubungkan ke database
include 'fungsi.php';


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8" />
    <title>PSB - Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #dbeafe 100%);
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

        .container {
            max-width: 760px;
            margin: 40px auto;
            background: #ffffff;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            padding: 32px;
        }

        .header {
            text-align: center;
            margin-bottom: 28px;
        }

        .header h2,
        .header p {
            margin: 12px 0;
        }

        .nav-list {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 16px;
            margin: 24px 0;
        }

        .nav-list li {
            margin: 0;
        }

        .nav-list a {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
        }

        .nav-list a:hover {
            text-decoration: underline;
        }

        .card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 24px;
        }

        .card h2 {
            margin-top: 0;
        }

        form {
            display: grid;
            gap: 14px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: fit-content;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 700;
            transition: background 0.2s ease;
        }

        input[type="submit"]:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h2>Sistem Penerimaan Siswa Baru</h2>
            <h2>SMP NEGERI 1 PANCASILA</h2>
            <p>Sistem Penerimaan Siswa Baru 2025/2026</p>
        </header>

        <section class="card">
            <h3>Buat Akun Pendaftaran</h3>
            <ul class="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="pendaftaran.php">Pendaftaran</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>

            <hr>
            <h2>Selamat Datang di Sistem Penerimaan Siswa Baru</h2>
            <hr>

            <form action="proses_pendaftaran.php" method="post">
                <div>
                    <label for="nama">Nama:</label>
                    <input type="text" id="nama" name="nama" required>
                </div>

                <div>
                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" required>
                </div>

                <div>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <input type="submit" value="Daftar">
            </form>
        </section>
    </div>
</body>
</html>