<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_sekolah");
$id = "";
$kelas_tujuan = "";
$error = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
$nama = $_GET['nama'];
if ($op === "") {
    header("location:http://localhost/web-sekolah/e-learning/");
}
if (isset($_POST['submit'])) {
    $nama_siswa = $_POST['nama'];
    $jawab = $_POST['jawab'];
    $nama_guru = $_POST['nama_guru'];
    $kelas = $_GET['kelas'];

    $sql = "INSERT INTO kumpul VALUES ('$id','$nama_siswa','$nama_guru','$jawab','$kelas')";
    $q1 = mysqli_query($koneksi, $sql);
    if ($q1) {
        echo "data terkirim";
    } else {
        echo "data gagal di kirim";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="hal-guru.css">
    <title>Document</title>
</head>

<body>
    <div class="title">
        <?php
        if (isset($_GET['nama'])) {
            $nama = $_GET['nama'];
        }

        ?>
        <h1>selamat datang <?php echo $nama ?></h1>
    </div>
    <div class="table">
        <table>
            <thead>
                <tr class="tr">
                    <th>nama guru</th>
                    <th>tugas</th>
                    <th>batas waktu</th>
                    <th>setting</th>
                </tr>
            </thead>
            <tbody>
                <?php


                if ($op == 'learning') {
                    $kelas_tujuan = $_GET['kelas'];
                    $sql = "SELECT * FROM tugas WHERE kelas_tujuan='$kelas_tujuan'";
                    $q1 = mysqli_query($koneksi, $sql);
                    if ($q1->num_rows > 0) {
                        while ($r1 = mysqli_fetch_array($q1)) {
                            $id = $r1['id'];
                            $nama_guru = $r1['nama_guru'];
                            $tugas = $r1['tugas'];
                            $deadline = $r1['deadline'];

                ?>
                            <tr>
                                <td><?php echo $nama_guru; ?></td>
                                <td><?php echo $tugas; ?></td>
                                <td><?php echo $deadline; ?></td>
                                <td><a href="halaman-murid.php?op=unduh&id=<?php echo $id ?>"><button>unduh</button></a></td>
                            </tr>
                <?php }
                    } else {
                        $error = "tidak ada tugas";
                    }
                }
                if (isset($_GET['unduh']) && isset($_GET['id'])) {
                    // Koneksi ke database
                    // Ambil ID dari parameter
                    $id = $_GET['id'];

                    // Query untuk mendapatkan file berdasarkan ID
                    $query = "SELECT tugas FROM tugas WHERE id = '$id' 
            ";
                    $result = mysqli_query($koneksi, $query);

                    // Periksa apakah file ditemukan
                    if ($result && mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $tugas = $row['tugas'];

                        // Tentukan nama file (ubah sesuai kebutuhan)
                        $nama_file = "tugas_" . $id; // Contoh nama file

                        // Set header untuk mendownload file
                        header("Content-Disposition: attachment; filename=$nama_file");
                        header("Content-Length: " . strlen($tugas));

                        // Output file ke browser
                        echo $tugas;
                        exit;
                    } else {
                        echo "File tidak ditemukan!";
                        exit;
                    }
                }
                ?>

            </tbody>
        </table>
    </div>
    <form action="" method="post">
        <h3>jawab tugas</h3>

        <label for="nama">nama lengkap</label>
        <input type="text" name="nama">
        <label for="jawab">jawab tugas</label>
        <input type="text" name="jawab">
        <label for="nama_guru">nama guru</label>
        <select name="nama_guru" id="">
            <?php
            $sql = "SELECT * FROM tugas WHERE kelas_tujuan='$kelas_tujuan'";
            $q1 = mysqli_query($koneksi, $sql);
            while ($r1 = mysqli_fetch_array($q1)) {
                $nama_guru = $r1['nama_guru'];


            ?>

                <option value="<?php echo $nama_guru ?>"><?php echo $nama_guru ?></option>
            <?php } ?>

        </select>
        <button name="submit" type="submit" id="kirim">kirim</button>
    </form>
    <h1><?php echo $error ?></h1>
</body>

</html>