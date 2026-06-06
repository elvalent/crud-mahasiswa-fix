<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard CRUD</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#f4f4f4;
            padding:30px;
        }
        .box{
            background:#fff;
            padding:25px;
            border-radius:10px;
        }
        a{
            display:inline-block;
            margin-top:15px;
            text-decoration:none;
            background:red;
            color:white;
            padding:10px 15px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>CRUD Dosen, Matkul, Jadwal</h2>

    <p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>

    <p>Project hasil penyusunan dari file yang diupload.</p>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>
