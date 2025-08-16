<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_sekolah");
$error = "";
$akun = "";
$id = "";

if (isset($_GET['nama'])) {
    $akun = $_GET['nama'];
} else {
    $akun = "";
}
if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
if (isset($_GET['delete'])) {
    $delete = $_GET['delete'];
} else {
    $delete = "";
}
if ($op === "delete") {
    $id = $_GET['id'];
    $sql = "DELETE FROM tugas WHERE id='$id'";
    $q1 = mysqli_query($koneksi, $sql);
}
if (isset($_POST['submit'])) {
    // Ambil data dari form
    $akun = $_GET['nama']; // Nama tabel
    $nama_guru = $_GET['nama'];
    // Nama tabel

    $folder = "tugas/";
    $tugas = $_FILES["tugas"]["name"];
    $tmp_name = $_FILES["tugas"]["tmp_name"]; // Perbaikan nama key
    $deadline = $_POST['deadline'];
    $kelas = $_POST['kelas']; // Ambil array kelas yang dipilih

    // Upload file ke folder
    if (move_uploaded_file($tmp_name, $folder . $tugas)) {
        echo "File berhasil diunggah.<br>";

        // Koneksi ke database (pastikan variabel $koneksi sudah didefinisikan)
        foreach ($kelas as $kelas_tujuan) {
            // Simpan data untuk setiap kelas yang dipilih
            $sql = "INSERT INTO tugas  VALUES ('$id','$nama_guru','$tugas', '$deadline', '$kelas_tujuan')";
            $q1 = mysqli_query($koneksi, $sql);

            if ($q1) {
                echo "Data berhasil dikirim ke kelas $kelas_tujuan.<br>";
            } else {
                echo "Gagal mengirim data ke kelas $kelas_tujuan.<br>";
            }
        }
    } else {
        echo "Gagal mengunggah file.";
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
        <h1>halaman guru</h1>
        <h3>selamat datang <?php echo $akun; ?></h3>
    </div>
    <div class="form">
        <h3>kirim tugas:</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <label for="tugas">Tugas</label>
            <input type="file" name="tugas" required>
            <br>
            <label for="deadline">Batas Waktu</label>
            <input type="date" name="deadline" required>
            <br>
            <label for="kelas">Kelas</label>
            <select name="kelas[]" multiple required>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
            </select>
            <br>
            <small>Tekan tombol <b>Ctrl</b> (atau Command di Mac) untuk memilih lebih dari satu kelas</small>

            <button type="submit" name="submit">Kirim</button>
        </form>


    </div>
    <div class="table">
        <table>
            <h3>tugas yang dikirim</h3>
            <thead>
                <tr>
                    <th>tugas dikirim</th>
                    <th>batas waktu</th>
                    <th>kelas</th>
                    <th>setting</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nama_guru = $_GET['nama'];
                $sql2 = "SELECT * FROM tugas WHERE nama_guru='$nama_guru'";
                $q2 = mysqli_query($koneksi, $sql2);

                if ($q2->num_rows > 0) {

                    while ($r1 = mysqli_fetch_array($q2)) {
                        $id = $r1['id'];
                        $tugas = $r1['tugas'];
                        $deadline = $r1['deadline'];
                        $kelas_tujuan = $r1['kelas_tujuan'];

                ?>
                        <tr>
                            <td><?php echo $tugas; ?></td>
                            <td><?php echo $deadline ?></td>
                            <td><?php echo $kelas_tujuan; ?></td>

                            <td><a href="halaman-guru.php?op=delete&id=<?php echo $id ?>&nama=<?php echo $nama_guru ?>" onclick="return confirm('hapus?')"><button>hapus</button></a></td>
                        </tr>
                        <h1><?php echo $error ?></h1>
                <?php }
                } else {
                    $error = "tidak ada tugas";
                }
                ?>
            </tbody>
        </table>
    </div>
    <h1><?php echo $error ?></h1>

    <div class="table">
        <table>
            <thead>
                <h3>tugas tugas yang di kumpul</h3>

                <tr>
                    <th>nama siswa</th>
                    <th>jawaban</th>
                    <th>kelas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nama_guru = $_GET['nama'];

                $sql3 = "SELECT * FROM kumpul WHERE nama_guru='$nama_guru' ORDER BY kelas DESC";
                $q3 = mysqli_query($koneksi, $sql3);
                if ($q3->num_rows > 0) {
                    while ($r1 = mysqli_fetch_array($q3)) {
                        $nama_siswa = $r1['nama_siswa'];
                        $jawab = $r1['jawab'];
                        $kelas = $r1['kelas'];
                ?>
                        <tr>
                            <td><?php echo $nama_siswa ?></td>
                            <td><?php echo $jawab ?></td>
                            <td><?php echo $kelas ?></td>

                        </tr>
                <?php }
                } else {
                    echo "<h1>belum ada yang mengumpulkan tugas</h1>";
                } ?>
            </tbody>
        </table>
    </div>

</body>

</html>