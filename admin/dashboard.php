<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_sekolah");
$disini = "";
$id = "";
$foto = "";


if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if ($op == 'editberita') {
    @$id    = $_GET['id'];
    $sql1  = "SELECT * FROM berita WHERE id = '$id'";
    $q1    = mysqli_query($koneksi, $sql1);
    $r1    = mysqli_fetch_array($q1);
    $foto  = $r1['foto'];
    $judul = $r1['judul'];
    $berita = $r1['berita'];

    $disini = "edit disini";
}

if ($op == 'editberita') {
    $sql1   = "UPDATE berita SET foto = '$foto', judul = '$judul',berita = '$berita' WHERE id = '$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $done = "data berhasil di update";
    }
}


if ($op == 'delete') {  //galeri
    $id = $_GET['id'];
    $sql1 = "DELETE FROM galeri WHERE id = '$id'";
    $q1   = mysqli_query($koneksi, $sql1);
}

if ($op == 'edit') {
    $id    = $_GET['id'];
    $sql1  = "SELECT * FROM galeri WHERE id = '$id'";
    $q1    = mysqli_query($koneksi, $sql1);
    $r1    = mysqli_fetch_array($q1);
    $foto  = $r1['foto'];

    $disini = "edit disini";
}

if ($op == 'deletekomen') {  //komen
    @$id = $_GET['id'];
    $sql1 = "DELETE FROM komentar WHERE id = '$id'";
    $q1   = mysqli_query($koneksi, $sql1);
}
if ($op == 'deletedaftar') {  //pendaftaran
    $no = $_GET['no'];
    $sql1 = "DELETE FROM daftar WHERE no = '$no'";
    $q1   = mysqli_query($koneksi, $sql1);
}
if ($op == 'deleteberita') {  //pendaftaran
    $id = $_GET['id'];
    $admin = $_GET['admin'];
    $sql1 = "DELETE FROM berita WHERE id = '$id'";
    $q1   = mysqli_query($koneksi, $sql1);
}
if ($op == 'deleteveri') {  //veri
    $id = $_GET['id'];
    $sql1 = "DELETE FROM guru_learning WHERE id = '$id'";
    $q1   = mysqli_query($koneksi, $sql1);
}
if ($op == 'deleteverimurid') {  //veri
    $id = $_GET['id'];
    $sql1 = "DELETE FROM murid_learning WHERE id = '$id'";
    $q1   = mysqli_query($koneksi, $sql1);
}



if (isset($_POST['submit'])) {
    @$judul = $_POST['judul'];
    @$berita  = $_POST['berita'];

    $folder = "images/";
    @$foto   = $_FILES["foto"]["name"];
    @$tmp_name = $_FILES["foto"]["tmp_name"];
    $file_ext = strtolower(pathinfo(@$foto, PATHINFO_EXTENSION));
    $allowed_extensions = array('jpg', 'jpeg', 'png');



    if (in_array($file_ext, $allowed_extensions) && $_FILES['foto']['size'] <= 2000000) {
        move_uploaded_file($tmp_name, $folder . $foto); // Pindahkan foto ke folder tujuan
    } else {
        $error = "File harus berupa JPG/PNG dan ukuran maksimal 2MB.";
    }
    if ($op == 'editberita') {
        $sql1 = "UPDATE berita SET foto='$foto',judul='$judul',berita='$berita' WHERE id='$id'";
        $q1 = mysqli_query($koneksi, $sql1);
    } else {
        $sql2 = "INSERT INTO berita VALUES('$id', '$foto','$judul', '$berita')";
        $q2 = mysqli_query($koneksi, $sql2);
        echo "data berhasil dikirim";
    }
    // insert berita
}
if (isset($_POST['submitgaleri'])) {
    $folder = "images/";
    @$foto   = $_FILES["foto"]["name"];
    @$tmp_name = $_FILES["foto"]["tmp_name"];
    move_uploaded_file($tmp_name, $folder . $foto); // Pindahkan foto ke folder tujuan

    if ($op === "edit") {
        $sql1   = "UPDATE galeri SET foto = '$foto' WHERE id = '$id'";
        $q1 = mysqli_query($koneksi, $sql1);
        if ($q1) {
            $done = "data berhasil di update";
        }
    } else {
        $sql1 = "INSERT INTO galeri VALUES('$id', '$foto')";
        mysqli_query($koneksi, $sql1);
        echo "data berhasail dikirim";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css" />
    <title>Document</title>
</head>

<body>
    <div class="title">
        <h1>Selamat Datang Di halaman Admin</h1>
        <p><a href="http://localhost:8080/web-sekolah" target="_blank">ke halaman utama</a></p>
    </div>
    <div class="left">
        <div class="sidebar">
            <div class="option">
                <h2><a href="#galery">galery</a></h2>
            </div>
            <div class="option">
                <h2><a href="#komen">komentar</a></h2>
            </div>
            <div class="option">
                <h2><a href="#daftar">data pendaftaran</a></h2>
            </div>
            <div class="option">
                <h2><a href="#verifikasi">verifikasi</a></h2>
            </div>


        </div>
        <div class="menu">
            <div class="berita">
                <h1>Tambahkan Berita</h1>
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="judul">judul berita:</label>
                    <input type="text" name="judul">
                    <label for="berita">berita:</label>
                    <input type="text" name="berita" id="">
                    <label for="foto">tambahkan foto</label>
                    <input type="file" name="foto">
                    <button name="submit" type="submit">kirim</button>
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>foto</th>
                            <th>judul</th>
                            <th>berita</th>
                            <th>setting</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM berita ORDER BY id ASC";
                        $q1 = mysqli_query($koneksi, $sql);
                        $urut = 1;

                        while ($r2 = mysqli_fetch_array($q1)) {
                            $id = $r2['id'];
                            $foto = $r2['foto'];
                            $judul = $r2['judul'];
                            $berita = $r2['berita'];

                        ?>

                            <tr>
                                <th><?php echo $urut++; ?></th>
                                <td><img src="images/<?php echo $foto; ?>" alt="" width="50%"></td>
                                <td><?php echo $judul; ?></td>
                                <td><?php echo $berita; ?></td>
                                <td><a href="dashboard.php?op=editberita&id=<?php echo $id; ?>"><button>edit</button></a>
                                    <a href="dashboard.php?op=deleteberita&id=<?php echo $id ?>&admin=<?php echo $admin ?>" onclick="return confirm('yakin ingin hapus')"><button>hapus</button></a>
                                </td>
                            </tr>

                        <?php  } ?>
                    </tbody>
                </table>
            </div>
            <div class="galeri" id="galery">
                <h1>galeri</h1>
                <form action="" method="post" enctype="multipart/form-data" id="editgalery">
                    <p><?php echo $disini; ?></p>
                    <label for="foto">upload foto</label>
                    <input type="file" name="foto" id="foto">
                    <button type="submit" name="submitgaleri" id="submit">submit</button>
                </form>
            </div>

            <div class="galeri-result">

                <h1>Tampilan Galery</h1>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>foto</th>
                            <th>setting</th>


                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql1 = "SELECT * FROM galeri ORDER BY id";
                        $q2   = mysqli_query($koneksi, $sql1);
                        $urut = 1;

                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id    = $r2['id'];
                            $foto  = $r2['foto'];



                        ?>

                            <tr>
                                <td scope="row"><?php echo $urut++; ?></td>
                                <td scope="row"><img src="images/<?php echo $foto; ?>" alt="" width="30%"></td>
                                <td scope="row"><a href="dashboard.php?op=edit&id=<?php echo $id; ?>#editgalery"><button type="button">edit</button></a>
                                    <a href="dashboard.php?op=delete&id=<?php echo $id; ?>" onclick="return confirm('yakin ingin di delete?')"><button>delete</button></a>
                                </td>



                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
            <div class="komen" id="komen">
                <h1>Komentar</h1>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>nama pengirim</th>
                            <th>Komentar</th>
                            <th>setting</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql1 = "SELECT * FROM komentar ORDER BY id";
                        $q2   = mysqli_query($koneksi, $sql1);
                        $urut   = 1;

                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id     = $r2['id'];
                            $email = $r2['email'];
                            $komen  = $r2['komentar'];



                        ?>

                            <tr>
                                <th><?php echo $urut++ ?></th>
                                <td><?php echo @$email; ?></td>
                                <td><?php echo @$komen; ?></td>
                                <td><a href="dashboard.php?op=deletekomen&id=<?php echo $id; ?>" onclick="return confirm('yakin ingin delete?')"><button>delete</button></a></td>

                            </tr>
                        <?php } ?>

                    </tbody>
                </table>

            </div>
            <div class="daftar" id="daftar"> <!--  pendaftaran -->
                <h1>Data Pendaftaran</h1>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>nomor</th>
                            <th>nama</th>
                            <th>tanggal lahir</th>
                            <th>jurusan</th>
                            <th>alamat</th>
                            <th>foto</th>
                            <th>setting</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql1 = "SELECT * FROM daftar ORDER BY id";
                        $q2   = mysqli_query($koneksi, $sql1);
                        $urut   = 1;


                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id     = $r2['id'];
                            $no = $r2['no'];
                            $nama = $r2['nama'];
                            $ttl  = $r2['ttl'];
                            $jurusan  = $r2['jurusan'];
                            $alamat  = $r2['alamat'];
                            $foto    = $r2['foto'];

                        ?>


                            <tr>
                                <th><?php echo $urut++; ?></th>
                                <td><?php echo @$no; ?></td>
                                <td><?php echo @$nama; ?></td>
                                <td><?php echo @$ttl; ?></td>
                                <td><?php echo @$jurusan; ?></td>
                                <td><?php echo @$alamat; ?></td>
                                <td><img src="images/<?php echo $foto; ?>" alt="<?php $nama ?>" width="100px"></td>
                                <td class="button"><a href="dashboard.php?op=editdaftar&id=<?php echo $id; ?>#edit"><button>edit</button></a>
                                    <a href="dashboard.php?op=deletedaftar&no=<?php echo $no; ?>" onclick="return confirm('yakin ingin delete?')"><button>delete</button></a>
                                    <a href="print.php?op=print&id=<?php echo $id; ?>" target="_blank"><button>print</button></a>
                                </td>

                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
                <?php
                if ($op == 'editdaftar') {
                    $id = $_GET['id'];
                    $sql4 = "SELECT * FROM daftar WHERE id='$id'";
                    $q4 = mysqli_query($koneksi, $sql4);
                    $r1 = mysqli_fetch_array($q4);
                    $id     = $r1['id'];
                    $no     = $r1['no'];
                    $nama   = $r1['nama'];
                    $ttl    = $r1['ttl'];
                    $jurusan = $r1['jurusan'];
                    $alamat = $r1['alamat'];
                    $foto = $r1['foto'];
                }
                if (isset($_POST['kirim'])) {
                    $no     = $_POST['no'];
                    $nama   = $_POST['nama'];
                    $ttl    = $_POST['ttl'];
                    $jurusan = $_POST['jurusan'];
                    $alamat = $_POST['alamat'];

                    $folder = "images/";
                    $foto   = $_FILES["foto"]["name"];
                    $tmp_name = $_FILES["foto"]["tmp_name"];
                    $file_ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
                    $allowed_extensions = array('jpg', 'jpeg', 'png', 'webp');
                    move_uploaded_file($tmp_name, $folder . $foto);



                    if ($op == 'editdaftar') {
                        $id = $_GET['id'];
                        $sql5   = "UPDATE daftar SET no = '$no', nama = '$nama',ttl = '$ttl',jurusan = '$jurusan',alamat = '$alamat',foto = '$foto' WHERE id = '$id'";
                        $q5 = mysqli_query($koneksi, $sql5);
                        if ($q5) {
                            $done = "data berhasil di update";
                        }
                    } else {
                        // $sql = "INSERT INTO daftar VALUES ('$id','$no','$nama','$ttl','$jurusan','$alamat','$foto')";
                        // $q1 = mysqli_query($koneksi, $sql);
                        //if ($q1) {
                        //     echo "data berhasil terkirim";
                        // } else {
                    }
                }


                ?>
                <form action="" method="post" enctype="multipart/form-data" id="edit">
                    <?php
                    if ($op == 'editdaftar') {
                        $id = $_GET['id'];
                        $sql4 = "SELECT * FROM daftar WHERE id='$id'";
                        $q4 = mysqli_query($koneksi, $sql4);
                        $r1 = mysqli_fetch_array($q4);
                        $id     = $r1['id'];
                        $no     = $r1['no'];
                        $nama   = $r1['nama'];
                        $ttl    = $r1['ttl'];
                        $jurusan = $r1['jurusan'];
                        $alamat = $r1['alamat'];
                        $foto = $r1['foto'];

                        echo "edit disini";


                    ?>
                        <label for="no">no pendaftaran</label>
                        <input type="number" name="no" value="<?php echo $no; ?>">
                        <label for="nama">nama</label>
                        <input type="text" name="nama" value="<?php echo $nama; ?>">
                        <label for=" ttl">Tanggal Lahir:</label>
                        <input type="date" name="ttl" value="<?php echo $ttl; ?>">
                        <label for=" jurusan">jurusan</label>
                        <select name="jurusan" aria-placeholder="jurusan">
                            <option>TKJ</option>
                            <option>BDP</option>
                            <option>AK</option>
                        </select>
                        <label for="alamat">alamat</label>
                        <input type="text" name="alamat" style="padding: 20px;" value="<?php echo $alamat; ?>">
                        <label for="foto">foto</label>
                        <input type="file" name="foto">
                        <a href="dashboard.php#daftar"> <button type="submit" name="kirim">edit</button></a>
                </form>
            <?php } ?>
            </div>
            <div class="verifikasi" id="verifikasi">
                <h1>akun guru</h1>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>akun</th>
                            <th>sandi</th>
                            <th>mapel</th>
                            <th>setting</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM guru_learning ORDER BY id DESC";
                        $q1 = mysqli_query($koneksi, $sql);
                        $urut = 1;
                        while ($r1 = mysqli_fetch_array($q1)) {
                            $id = $r1['id'];
                            $akun = $r1['akun'];
                            $sandi = $r1['sandi'];
                            $mapel = $r1['mapel'];

                        ?>
                            <tr>
                                <th><?php echo $urut++; ?></th>
                                <td><?php echo $akun; ?></td>
                                <td><?php echo $sandi; ?></td>
                                <td><?php echo $mapel; ?></td>
                                <td>
                                    <a href="dashboard.php?op=deleteveri&id=<?php echo $id; ?>" onclick="return confirm('yakin ingin hapus akun')"><button>hapus</button></a>
                                    <a href="verifikasi.php?op=verifikasi&id=<?php echo $id; ?>"><button>verifikasi</button></a>

                                </td>


                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="verifikasi">
                    <h1>akun siswa</h1>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>nama</th>
                                <th>kelas</th>
                                <th>jurusan</th>
                                <th>nis</th>
                                <th>sandi</th>
                                <th>setting</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM murid_learning ORDER BY id DESC";
                            $q1 = mysqli_query($koneksi, $sql);
                            $urut = 1;
                            while ($r1 = mysqli_fetch_array($q1)) {
                                $id = $r1['id'];
                                $nama = $r1['nama'];
                                $kelas = $r1['kelas'];
                                $jurusan = $r1['jurusan'];
                                $nis = $r1['nis'];
                                $sandi = $r1['sandi'];

                            ?>
                                <tr>
                                    <th><?php echo $urut++; ?></th>
                                    <td><?php echo $nama; ?></td>
                                    <td><?php echo $kelas; ?></td>
                                    <td><?php echo $jurusan; ?></td>
                                    <td><?php echo $nis; ?></td>
                                    <td><?php echo $sandi; ?></td>

                                    <td>
                                        <a href="dashboard.php?op=deleteverimurid&id=<?php echo $id; ?>" onclick="return confirm('yakin ingin hapus akun')"><button>hapus</button></a>
                                        <a href="verifikasi-murid.php?op=verifikasi&id=<?php echo $id; ?>"><button>verifikasi</button></a>

                                    </td>


                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>

</body>

</html>