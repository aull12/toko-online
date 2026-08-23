<div class="shadow p-3 mb-3 bg-white rounded">
    <h1><b>halaman hapus pelanggan</b></h1>
</div>

<?php
$id_kategori = $_GET['id'];


$koneksi->query("DELETE  FROM kategori WHERE id_kategori='$id_kategori' ");
echo "<script>alert('data berhasil di hapus');</script>";
echo "<script>location='index.php?halaman=kategori;</script>";
?>