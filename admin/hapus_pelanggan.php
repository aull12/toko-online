<div class="shadow p-3 mb-3 bg-white rounded">
    <h1><b>halaman hapus kategori</b></h1>
</div>

<?php
$id_pelanggan = $_GET['id'];


$koneksi->query("DELETE  FROM pelanggan WHERE id_pelanggan='$id_pelanggan' ");
echo "<script>alert('data berhasil di hapus');</script>";
echo "<script>location='index.php?halaman=pelanggan;</script>";
?>