<?php
session_start();

//koneksi ke database
include 'koneksi.php';


// jika tombol login ditekan
if (isset($_POST['login'])) {

  $email = $_POST['email'];
  $password = $_POST['password'];

  // Melakukan query pada tabel pelanggan
  $ambil = $koneksi->query("SELECT * FROM pelanggan WHERE email_pelanggan='$email' AND password_pelanggan='$password'");

  // Mengecek akun yang cocok (email & password)
  $akunyangcocok = $ambil->num_rows;

  // Jika ada akun yang cocok
  if ($akunyangcocok == 1) {
    // Mendapatkan aku dalam bentuk array
    $akun = $ambil->fetch_assoc();

    // Simpan di session
    $_SESSION["pelanggan"] = $akun;


    echo "<script>alert('Anda berhasil login!');</script>";
    echo "<script>location='index.php';</script>";

    // Jika sudah belanja
    if (isset($_SESSION['keranjang']) or !empty($_SESSION['keranjang'])) {
      echo "<meta http-equiv='refresh' content='1;url=checkout.php'>";
    } else {
      echo "<meta http-equiv='refresh' content='1;url=index.php'>";
    }
  } else {
    // echo "<script>alert('Gagal login')</script>";
    // echo "<script>location='login.php';</script>";
    echo "<div class='alert alert-danger'>Login gagal!</div>";
    echo "<meta http-equiv='refresh' content='1;url=login.php'>";
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Pelanggan</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <?php include 'templates/navbar.php'; ?>

  <div class="container">
    <div class="row justify-content-center mt-5">
      <div class="card my-5 col-md-6 col-md-offset-8">
        <div class="card-body p-0">
          <div class="row">

            <div class="col-lg-12">
              <div class="p-5 mt-5">
                <div class="text-center mb-4">
                  <h3 class="panel-title">Login Pelanggan</h3>
                </div>

                <div class="panel-body">

                  <form action="" method="post">
                    <div class="form-group">
                      <label for="">Email</label>
                      <input type="email" class="form-control" name="email">
                    </div>
                    <div class="form-group">
                      <label for="">Password</label>
                      <input type="password" class="form-control" name="password">
                    </div>
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                  </form>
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