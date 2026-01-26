<?php
include "../config/koneksi.php";
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($conn,"INSERT INTO produk (nama,kategori,harga,stok) VALUES ('$nama','$kategori',$harga,$stok)");
    header("Location: produk_index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Produk</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-gray-100 min-h-screen flex">
  <?php include "../layout/sidebar.php"; ?>
  <div class="flex-1 p-6">
    <h2 class="text-2xl font-bold mb-6">Tambah Produk</h2>
    <form method="post" class="bg-white shadow-md rounded p-6 w-96">
      <div class="mb-4">
        <label class="block mb-2 font-semibold">Nama</label>
        <input type="text" name="nama" required class="border rounded w-full py-2 px-3">
      </div>
      <div class="mb-4">
        <label class="block mb-2 font-semibold">Kategori</label>
        <select name="kategori" class="border rounded w-full py-2 px-3">
          <option value="makanan">Makanan</option>
          <option value="minuman">Minuman</option>
          <option value="cemilan">Cemilan</option>
        </select>
      </div>
      <div class="mb-4">
        <label class="block mb-2 font-semibold">Harga</label>
        <input type="number" name="harga" required class="border rounded w-full py-2 px-3">
      </div>
      <div class="mb-4">
        <label class="block mb-2 font-semibold">Stok</label>
        <input type="number" name="stok" required class="border rounded w-full py-2 px-3">
      </div>
      <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded w-full">Simpan</button>
    </form>
  </div>
</body>
</html>