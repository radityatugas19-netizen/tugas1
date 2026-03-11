<?php
    include 'koneksi.php';
    $query = "SELECT * FROM daftar_siswa";
    $result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Sederhana</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="navbar">
        <div></div>
    </div>

    <div class="sidebar">
        <div class="logo">
            <a href="">SMK <span>Bisa</span></a>
        </div>
        <div class="menu-sidebar">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
            </ul>
            <ul>
                <li class="active"><a href="daftarsiswa.php">Daftar Siswa</a></li>
            </ul>
            <ul>
                <li><a href="">Setting</a></li>
            </ul>
        </div>
    </div>

    <section class="content">
        <div class="container">
            <div class="header">
                <h3>Daftar Siswa</h3>
            </div>
            
            <div class="content-tambah">
                <a href="tambah.php">tambah</a>
            </div>

            <table class="content-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Jurusan</th>
                        <th>Alamat</th>
                        <th>NISN</th>
                        <th>Nama Ayah</th>
                        <th>Nama Ibu</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php while($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td><?= $row["nama"]; ?></td>
                        <td><?= $row["nis"]; ?></td>
                        <td><?= $row["jurusan"]; ?></td>
                        <td><?= $row["alamat"]; ?></td>
                        <td><?= $row["nisn"]; ?></td>
                        <td><?= $row["nama_ayah"]; ?></td>
                        <td><?= $row["nama_ibu"]; ?></td>
                        <td><?= $row["tempat_lahir"]; ?></td>
                        <td><?= $row["tanggal_lahir"]; ?></td>
                        <td><?= $row["jenis_kelamin"]; ?></td>
                        <td class="content-setting">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="edit">Edit</a>
                            <a href="delete.php?id=<?= $row['id']; ?>" class="delete">Delete</a>
                        </td>
                    </tr>
                    <?php $i++; ?>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</body>
</html>