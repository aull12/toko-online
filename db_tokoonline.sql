-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Apr 2024 pada 18.25
-- Versi server: 10.4.17-MariaDB
-- Versi PHP: 8.0.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tokoonline`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'aulia', 'aulia', 'aulia'),
(3, 'admin', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(5) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Hp'),
(2, 'Lenovo'),
(4, 'Dell'),
(5, 'Miscrosoft'),
(7, 'Macbook');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ongkir`
--

CREATE TABLE `ongkir` (
  `id_ongkir` int(11) NOT NULL,
  `nama_kota` varchar(100) NOT NULL,
  `tarif` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ongkir`
--

INSERT INTO `ongkir` (`id_ongkir`, `nama_kota`, `tarif`) VALUES
(1, 'Demak', 20000),
(2, 'Cirebon', 30000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `email_pelanggan` varchar(100) NOT NULL,
  `password_pelanggan` varchar(50) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `telepon_pelanggan` varchar(100) NOT NULL,
  `alamat_pelanggan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `email_pelanggan`, `password_pelanggan`, `nama_pelanggan`, `telepon_pelanggan`, `alamat_pelanggan`) VALUES
(9, 'admin@gmail.com', 'admin', 'admin', '087868121452', 'padang'),
(10, 'aulia21@gmail.com', 'aulia', 'aulia', '082169970789', 'painan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `bank` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `bukti` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pembelian`, `nama`, `bank`, `jumlah`, `tanggal`, `bukti`) VALUES
(12, 29, 'sadam', 'dana', 1563000, '2024-04-01', '20240401111713sa.png'),
(13, 30, 'hana', 'bsi', 20314999, '2024-04-02', '20240402055047a.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `total_pembelian` int(11) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `status_pembelian` varchar(100) NOT NULL DEFAULT 'pending',
  `resi_pengiriman` varchar(50) NOT NULL,
  `totalberat` int(11) NOT NULL,
  `provinsi` varchar(255) NOT NULL,
  `distrik` varchar(255) NOT NULL,
  `tipe` varchar(255) NOT NULL,
  `kodepos` varchar(255) NOT NULL,
  `ekspedisi` varchar(255) NOT NULL,
  `paket` varchar(255) NOT NULL,
  `ongkir` int(11) NOT NULL,
  `estimasi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_pelanggan`, `tanggal_pembelian`, `total_pembelian`, `alamat_pengiriman`, `status_pembelian`, `resi_pengiriman`, `totalberat`, `provinsi`, `distrik`, `tipe`, `kodepos`, `ekspedisi`, `paket`, `ongkir`, `estimasi`) VALUES
(29, 10, '2024-04-01', 1563000, '                      painan', 'lunas', '5417653766', 1000, 'Sumatera Barat', 'Pesisir Selatan', 'Kabupaten', '25611', 'jne', 'REG', 63000, '5-6'),
(30, 10, '2024-04-02', 20314999, '                      painan', 'barang dikirim', '5624376278', 5000, 'Sumatera Barat', 'Pesisir Selatan', 'Kabupaten', '25611', 'jne', 'REG', 315000, '5-6');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian_produk` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `berat` int(11) NOT NULL,
  `subberat` int(11) NOT NULL,
  `subharga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian_produk`, `id_pembelian`, `id_produk`, `jumlah`, `nama`, `harga`, `berat`, `subberat`, `subharga`) VALUES
(12, 11, 2, 1, 'Laptop Acer 212', 500000, 1000, 1000, 500000),
(13, 0, 1, 1, 'Laptop Asus xix', 1500000, 1000, 1000, 1500000),
(14, 0, 2, 1, 'Laptop Acer 212', 500000, 1000, 1000, 500000),
(15, 12, 1, 1, 'Laptop Asus xix', 1500000, 1000, 1000, 1500000),
(16, 12, 2, 1, 'Laptop Acer 212', 500000, 1000, 1000, 500000),
(17, 13, 2, 2, 'Laptop Acer 212', 500000, 1000, 2000, 1000000),
(18, 13, 3, 2, 'Laptop macbook 212', 2500000, 1200, 2400, 5000000),
(23, 16, 3, 2, 'Laptop macbook 212', 2500000, 1200, 2400, 5000000),
(24, 16, 4, 1, 'Laptop Pro', 3000000, 2000, 2000, 3000000),
(25, 17, 4, 2, 'Laptop Pro', 3000000, 2000, 4000, 6000000),
(26, 18, 4, 2, 'Laptop Pro', 3000000, 2000, 4000, 6000000),
(27, 19, 1, 2, 'Laptop Asus xix', 1500000, 1000, 2000, 3000000),
(28, 20, 3, 1, 'Laptop macbook 212', 2500000, 1200, 1200, 2500000),
(29, 21, 1, 1, 'Laptop Asus xix', 1500000, 1000, 1000, 1500000),
(30, 22, 6, 1, 'Buku Koding', 60000, 600, 600, 60000),
(31, 23, 2, 1, 'Laptop Acer 212', 500000, 1000, 1000, 500000),
(32, 24, 6, 1, 'celan chino', 60000, 600, 600, 60000),
(33, 25, 5, 1, 'baju kaos ', 100000, 100, 100, 100000),
(34, 26, 1, 1, 'Laptop Asus xix', 1500000, 1000, 1000, 1500000),
(35, 27, 5, 1, 'baju kaos ', 100000, 100, 100, 100000),
(36, 27, 6, 1, 'celan chino', 60000, 600, 600, 60000),
(37, 28, 1, 1, 'Laptop Asus xix', 1500000, 1000, 1000, 1500000),
(38, 29, 1, 1, 'Laptop Asus xix', 1500000, 1000, 1000, 1500000),
(39, 30, 18, 1, 'Dell Precision 5540 intel Xeon-E2276M', 19999999, 5000, 5000, 19999999);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_kategori` int(5) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga_produk` int(11) NOT NULL,
  `berat_produk` int(11) NOT NULL,
  `foto_produk` varchar(100) NOT NULL,
  `deskripsi_produk` text NOT NULL,
  `stok_produk` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `nama_produk`, `harga_produk`, `berat_produk`, `foto_produk`, `deskripsi_produk`, `stok_produk`) VALUES
(1, 1, 'Hp Laptop 15 i5 Gen 10', 5399999, 5000, '1.jpeg', '                              Processor Intel core i5-1035G7 (8Cpus)\r\nRam 8gb\r\nSsd 256gb\r\nLayar 15inch TOUCHSCREEN\r\nIntel Iris Plus Graphics\r\nPort (Usb X2, Type C, HDMI, Jacksound, Sd card)\r\nWindows 11                        ', 1),
(2, 1, 'Hp Victus 16 i5 gen 11', 10499999, 5000, '8.jpeg', '                    Processor Intel Core i5-11400H Cpu 2,70Ghz up to 4,5ghz (12Cpus)\r\nRam 16gb ddr4\r\nSsd 512gb NVMe \r\nVGA CARD NVIDIA GeForce RTX 3050 4gb\r\nLayar 15inch IPS FHD\r\nKeyboard backlit (Numeric)\r\nPort (Usb C, Usb A x3, HDMI, Lan, Jacksound, Sd card)\r\nWindo                ', 1),
(3, 1, 'Hp Zbook 15 g3 i7', 7599999, 6000, '21.jpeg', '                    Ram 8gb ssd 256gb VGA NVIDIA Quadro M1000M 2gb                ', 1),
(4, 1, 'Hp Elitebook 840 g3 i5', 4499999, 4000, '18.jpeg', '                    Processor i5-6300U @2.50Ghz 4CPUs\r\nRAM 8gb ddr4 \r\nSSD Nvme 256GB\r\nVGA intel HD Graphics 520\r\nLayar / Display 14 inch Full hd\r\nResolusi 1920x1080 \r\nTouchscreen\r\nWindows 10 Pro \r\nBacklite keyboard (Keyboard nyala)\r\nUsb Type C\r\nPort USB x2, Lan, d                   ', 1),
(5, 1, 'Hp Elitebook 830 g5 i5', 5790000, 4000, '19.jpeg', '                    Prossesor Intel Core i5-8350U CPU @1.9GHz (8Cpus)\r\nRam 8gb ddr4 \r\nStorage Ssd M.2 Nvme 256gb\r\nVga Intel Hd Graphich 620\r\nLayar 14 inch \r\nResolusi 1920X1080 Full hd (Ips, Antiglare)\r\nTouchscreen\r\nBluetooth,WiFi, webcam\r\nLan, Usb type C, Usb 3.0 x2                         ', 1),
(6, 2, ' Lenovo Thinkpad x1 carbon i5', 4999999, 5000, '3.jpeg', '          Processor Intel core i5-8250U Cpu 1,80Ghz (8Cpus)\r\nRam 8gb ddr4\r\nSsd 256gb NVMe\r\nIntel UHD Graphics 620\r\nLayar 14inch IPS FHD\r\nKeyboard backlight\r\nFinger print\r\nPort (Usb x2, Type C x2,HDMI, Jacksound, kenshinton lock)\r\nWindows 10 Pro        ', 1),
(7, 4, 'Dell Inspiron 5567 5000 i7', 5699999, 5000, '16.jpeg', '          Prossesor Intel Core i7-7500U CPU @2,90GHz (4Cpus)\r\nRam 8gb ddr4 \r\nStorage Ssd 256gb\r\nVga Card Amd Radeon R7 M440 4gb\r\nLayar 15,6 inch \r\nResolusi 1920x1080 fhd\r\nKeyboard Numeric\r\nBluetooth,WiFi, webcam\r\nLan, hdmi, Dvd room, Usb x3,Jacksound \r\nWi              ', 1),
(8, 5, 'Microsoft Surface Laptop 3', 7499999, 4000, '10.jpeg', '                    Processor : Quad-core 10th Gen Intel® Core™ i5-1035G7 Processor\r\nMemory : RAM 8GB LPDDR4x RAM\r\nStorage : 256GB SSD NVME 2230 PCIE\r\nVGA : Intel® Iris™ Plus Graphics\r\nDisplay : 13.5” PixelSense™ Display 2256 x 1504 (201 PPI) Aspect ratio: 3:2, 10 point                ', 1),
(9, 7, 'Macbook Pro 2015 intel core  i7', 8499999, 4000, '20.jpeg', '                    core  i7\r\nram 16gb \r\nssd 512gb                ', 1),
(10, 5, 'Microsoft Surface pro 4 i5', 3700000, 4000, '5.jpeg', '                    Microsoft Surface Pro 4 Core i5 gen 6 2,40Ghz (4Cpus) Ram 4gb ddr4 Ssd 128gb Layar 12,5inch QHD Touchscreen, Hybrid (Keyboard bisa lepas), Keyboard Backlit                ', 1),
(11, 2, 'Lenovo Thinkped T470S i7', 4199999, 5000, '6.jpeg', '          Processor Intel core i7-7600U @ 2,90Ghz (4Cpus)\r\nRam 12gb ddr4\r\nSsd 256gb \r\nLayar 14inch IPS FHD\r\nDUAL Baterai\r\nPort (Usb x3, Type C, HDMI, Sim card, Lan, jacksound, kenshinton lock)\r\nWindows 10 Pro                ', 1),
(12, 2, 'Lenovo Thinkbook core i5 gen 10', 5499999, 5000, '7.jpeg', '          Processor Intel Core i5-10210 Cpu 2,1Ghz up to 4,5ghz (8Cpus)\r\nRam 16gb ddr4\r\nSsd 256gb\r\nLayar 14inch IPS FHD\r\nKeyboard backlit\r\nFinger\r\nPort (Type C x2, Usb x3, HDMI, Lan, Jacksound, Sd card)\r\nWindows 11 pro        ', 1),
(13, 2, 'Lenovo Thinkped t470 i5', 2900000, 5000, '9.jpeg', '          Core i5 gen 6 2,40ghz (4cpus)\r\nRam 8gb \r\nSsd 256gb\r\nLayar 14inch Full hd\r\nKeyboard backlit\r\nDual Baterai\r\nPort (Usb x3, Hdmi,lan, Type C, Sd card, jacksound, kenshinton lock)\r\nWindows 10 Pro        ', 1),
(14, 2, 'Lenovo Thinkped x1 carbon  i5', 2470000, 4000, '11.jpeg', '           Processor Intel core i5-3337U CPU @ 1,80Ghz Turbo Booster 3,00Ghz (4Cpus)\r\nRam 4gb\r\nSSD 128gb \r\nIntel HD Graphics 4000\r\nLayar 14inch\r\nResolusi 1600 X 900 HD+\r\nKamera, Wifi, Bluetooth\r\nPort (Usb X2, Mini display, jacksound, Kensington lock)\r\nWindo                ', 1),
(15, 2, 'Lenovo Thinkpad l440', 2399999, 5000, '13.jpeg', '           Processor Intel core i5-4210M CPU @ 2,60Ghz (4 CPUs)\r\nRam 4gb Ddr3 (Slot 2, masih bisa diupgrade)\r\nSSD 256gb\r\nIntel HD Graphics 4600\r\nLayar 14Inch\r\nResolusi 1600 X 900 HD+\r\nKamera, Wifi, Bluetooth\r\nPort (Usb X4, Vga, Display, Jacksound, Lan, Kensi                ', 1),
(16, 4, 'Dell Latitude 5480 i7', 3999999, 5000, '2.jpeg', '          Processor Intel core i7-7820HQ @ 2,90Ghz (8Cpus)\r\nRam 8gb\r\nSsd 256gb\r\nLayar 14inch FHD\r\nIntel HD Graphics 630\r\nPort (Usb x3, Type C, Hdmi, Lan, VGA, Sd card, Sc, Jacksound, Kenshinton Lock)\r\nWindows 10 Pro                ', 1),
(17, 4, '	 Dell Latitude 740 i7 gen 8', 4720000, 5000, '4.jpeg', '          Processor Intel core i7-8665U Cpu 2,1 Ghz (8Cpus)\r\nRam 16gb ddr4\r\nSsd 256gb NVMe\r\nIntel UHD Graphics 620\r\nLayar 13,3inch\r\nPort (Usb x2, Type C,HDMI, Jacksound, kenshinton lock)\r\nWindows 11 pro\r\n        ', 1),
(18, 4, 'Dell Precision 5540 intel Xeon-E2276M', 19999999, 5000, '12.jpeg', '          Prossesor Intel Xeon E-2276M CPU @ 2.80GHz (12 CPUs) up to 5.00Ghz\r\nRam 24Gb ddr4\r\nSsd 512gb\r\nVga Card NVIDIA Quadro T2000 Vram 4gb\r\nLayar 15inch\r\nResolusi 3840X2160 4K TOUCHSCREEN\r\nKeyboard Backlit \r\nWebcam, Bluetooth, WiFi\r\nPort Hdmi, usb 3.0 x3, Type C Sd card, jacksound        ', 0),
(19, 4, 'Dell Latitude 7400 i5', 5499999, 4000, '14.jpeg', '          Processor i5-8365U CPU @ 1,90Ghz (8CPUs)\r\nRAM 8GB DDR4\r\nSSD 256GB nvme\r\nVGA Intel UHD Graphics 620\r\nLayar 14 Inch\r\nResolusi 1920x1080 FHD\r\nWebcam, wifi, bluetooth\r\nBacklite keyboard (Keyboard nyala)\r\nBaterai status Excellent\r\nPort usb Type C,Hdm        ', 1),
(20, 4, 'Dell Latitude 7490 core i5', 5699999, 4000, '15.jpeg', '          Processor i5-8350U 1.90Ghz 8CPUs\r\nRAM 8gb ddr4 \r\nSSD Nvme 256GB\r\nVGA intel HD Graphics 620\r\nLayar / Display 14 inch Full hd\r\nResolusi 1920x1080\r\nWebcam \r\nWindows 10 pro \r\nBacklite keyboard (Keyboard nyala)\r\nThunder bolt port\r\nPort USB Type C        ', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_foto`
--

CREATE TABLE `produk_foto` (
  `id_produk_foto` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_produk_foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `produk_foto`
--

INSERT INTO `produk_foto` (`id_produk_foto`, `id_produk`, `nama_produk_foto`) VALUES
(2, 8, 'vinicius-amnx-amano-fdiXdOdYtLE-unsplash.jpg'),
(3, 8, 'sincerely-media-CXYPfveiuis-unsplash.jpg'),
(5, 8, '20200905085618sincerely-media-CXYPfveiuis-unsplash.jpg'),
(6, 6, 'sincerely-media-CXYPfveiuis-unsplash.jpg'),
(7, 7, '211.png'),
(8, 8, 'WhatsApp Image 2024-01-01 at 22.21.22_5fe3a56d.jpg'),
(9, 9, '20.jpeg'),
(10, 10, '5.jpeg'),
(11, 11, '6.jpeg'),
(12, 12, '7.jpeg'),
(13, 13, '9.jpeg'),
(14, 14, '11.jpeg'),
(15, 15, '13.jpeg'),
(16, 16, '2.jpeg'),
(17, 17, '4.jpeg'),
(18, 18, '12.jpeg'),
(19, 19, '14.jpeg'),
(20, 20, '15.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `ongkir`
--
ALTER TABLE `ongkir`
  ADD PRIMARY KEY (`id_ongkir`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indeks untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian_produk`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `produk_foto`
--
ALTER TABLE `produk_foto`
  ADD PRIMARY KEY (`id_produk_foto`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `ongkir`
--
ALTER TABLE `ongkir`
  MODIFY `id_ongkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  MODIFY `id_pembelian_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `produk_foto`
--
ALTER TABLE `produk_foto`
  MODIFY `id_produk_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
