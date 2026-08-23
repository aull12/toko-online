<?php
//koneksi ke database
include 'koneksi.php';

// Jika tombol daftar ditekan
if (isset($_POST['daftar'])) {
  // Mengambil isian nama, email, password, alamat, telepon
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $alamat = $_POST['alamat'];
  $telepon = $_POST['telepon'];

  // Cek apakah email sudah digunakan atau belum
  $ambil = $koneksi->query("SELECT * FROM pelanggan WHERE email_pelanggan='$email'");
  $yangcocok = $ambil->num_rows;
  if ($yangcocok == 1) {
    echo "<div class='alert alert-danger'>Pendaftaran gagal, email sudah digunakan!</div>";
    echo "<meta http-equiv='refresh' content='1;url=daftar.php'>";
  } else {
    // Insert ke tabel pelanggan
    $koneksi->query("INSERT INTO pelanggan(email_pelanggan, password_pelanggan, nama_pelanggan, telepon_pelanggan, alamat_pelanggan) VALUES('$email', '$password', '$nama', '$telepon', '$alamat')");
    echo "<div class='alert alert-success'>Pendaftaran sukses, Silahkan login</div>";
    echo "<meta http-equiv='refresh' content='1;url=login.php'>";
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pelanggan</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <!-- navbar -->
  <?php include 'templates/navbar.php'; ?>


  <div class="container">
    <div class="row justify-content-center mt-5">
      <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">

          <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
              <!-- Nested Row within Card Body -->
              <div class="row">
                <div class="col-lg-12">
                  <div class="p-5 mt-5">
                    <div class="text-center">
                      <h3 class="panel-title">Daftar Pelanggan</h3>
                    </div>


                    <form action="" enctype="multipart/form-data" method="post" class="user">

                      <div class="form-group row">
                        <label for="nama" class="control-label col-md-3">Nama :</label>
                        <div class="col-md-7">
                          <input type="text" class="form-control" name="nama" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="email" class="control-label col-md-3">Email :</label>
                        <div class="col-md-7">
                          <input type="email" class="form-control" name="email" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="password" class="control-label col-md-3">Password :</label>
                        <div class="col-md-7">
                          <input type="password" class="form-control" name="password" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="alamat" class="control-label col-md-3">Alamat :</label>
                        <div class="col-md-7">
                          <textarea name="alamat" id="" cols="30" rows="4" class="form-control" required></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="telepon" class="control-label col-md-3">Telepon / HP :</label>
                        <div class="col-md-7">
                          <input type="text" class="form-control" name="telepon" required>
                        </div>
                      </div>

                      <div class="text-center mb-2">
                        <button class="btn btn-primary" name="daftar">Daftar</button>
                      </div>

                    </form>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include 'templates/footer.php'; ?>
  <script src="main.js"></script>
</body>

</html>