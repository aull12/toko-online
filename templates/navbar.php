<nav class="navbar">
  <a href="index.php" class="navbar-logo">Wijaya <sup>Komputer</sup></a>
  <div class="navbar-menu">
    <a href="index.php">beranda</a>
    <a href="produk.php">produk</a>
    <a href="tentang_kami.php">tentang kami</a>
    <a href="kontak.php">kontak</a>
  </div>
  <div class="navbar-icon">
    <div class="row">
      <div class="col-md-6">
        <form action="pencarian.php" method="get" class="navbar-form">
          <div class="input-group">
            <input type="text" class="form-control" name="keyword">
            <div class="input-group-btn">
              <button class="btn btn-outline-dark"><i class="fas fa-search"></i></button>
            </div>
          </div>
        </form>
      </div>
      <div class="col-sm-6 mt-2">
        <a href="#" id="btn-keranjang"><i class="fas fa-shopping-cart"></i></a>
        <a href="riwayat.php" id=""><i class="fa fa-history"></i></a>
        <a href="#" id="btn-user"><i class="fas fa-user"></i></a>

        <a href="#" id="btn-menu"><i class="fas fa-bars"></i></a>
      </div>
    </div>

  </div>
  <div class="user">
    <?php if (isset($_SESSION["pelanggan"])) : ?>
      <li><a href="logout.php">Logout</a></li>

      <!-- Selain itu (belum login / belum ada session pelanggan) -->
    <?php else : ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="daftar.php">Daftar</a></li>
    <?php endif; ?>
  </div>


  <div class="cok">
    <?php if (isset($_SESSION["pelanggan"])) : ?>
      <li><a href="keranjang.php">keranjang</a></li>
      <li><a href="checkout.php">checkout</a></li>
      <!-- Selain itu (belum login / belum ada session pelanggan) -->
    <?php else : ?>

      <li><a href="daftar.php">Daftar</a></li>
    <?php endif; ?>
  </div>

</nav>