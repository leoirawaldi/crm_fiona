<?php
// Authentication
// include "../../../config/authentication_kustomer.php";

session_start();
$image_path = "../../../img_logo/zal_marking2.png";

function watermark_image($oldimage_name)
{
  global $image_path;
  list($owidth, $oheight) = getimagesize($oldimage_name);
  $width = $owidth;
  $height = $oheight;
  $im = imagecreatetruecolor($width, $height);
  $img_src = imagecreatefromjpeg($oldimage_name);
  imagecopyresampled($im, $img_src, 0, 0, 0, 0, $width, $height, $owidth, $oheight);
  $watermark = imagecreatefrompng($image_path);
  list($w_width, $w_height) = getimagesize($image_path);
  $pos_x = $width - $w_width - 5;
  $pos_y = $height - $w_height - 5;
  imagecopy($im, $watermark, $pos_x, $pos_y, 0, 0, $w_width, $w_height);
  imagejpeg($im, $oldimage_name, 100);
  imagedestroy($im);
  return true;
}

if (empty($_SESSION['username']) and empty($_SESSION['passuser'])) {
  echo "
    <link href='../../css/stylesheet.css' rel='stylesheet' type='text/css'>
    <link rel='shortcut icon' href='../favicon.png' />";
  echo "
    <body class='special-page'>
    <div id='container'>
    <section id='error-number'>
    <center><div class='gembok'><img src='../../img/lock.png'></div></center>
    <h1>AKSES ILEGAL</h1>
    <p class='maaf'>Untuk mengakses modul, Anda harus login dahulu!</p><br/>
    </section>
    <section id='error-text'>
    <p><a class='tombol' href=../../index.php><b>LOGIN DISINI</b></a></p>
    </section>
    </div>";
} else {
  include "../../../config/koneksi.php";
  include "../../../config/library.php";
  include "../../../config/fungsi_thumb.php";
  include "../../../config/fungsi_seo.php";

  $module = $_GET['module'];
  $act = $_GET['act'];

  // Update status order
  if ($module == 'konfirmasi' and $act == 'update') {
    $pembayaran = 'No Order : ' . $_POST['noorder'] . '<br>Pada Tanggal : ' . $_POST['tglbayar'] . '<br>Sebesar : ' . $_POST['besarbayar'] . '<br>Dari : ' . $_POST['namabank'] . '<br>No Rekening : ' . $_POST['norekening'] . '<br>Atas Nama : ' . $_POST['nama'];
    mysql_query("UPDATE orders SET pembayaran='$pembayaran', id_bank = '$_POST[nama_bank]' WHERE id_orders='$_POST[noorder]'");

    // Ambil ID pelanggan dari order
    $id_pelanggan_query = mysql_query("SELECT id_kustomer FROM orders WHERE id_orders='$_POST[noorder]'");
    $id_pelanggan_data = mysql_fetch_array($id_pelanggan_query);
    $id_pelanggan = $id_pelanggan_data['id_kustomer'];

    // Set poin pelanggan menjadi 0
    // mysql_query("UPDATE kustomer SET poin = 0 WHERE id_kustomer = '$id_pelanggan'");

    $lokasi_file = $_FILES['fupload']['tmp_name'];
    $tipe_file = $_FILES['fupload']['type'];
    $nama_file = $_FILES['fupload']['name'];
    $acak = rand(1, 99);
    $nama_file_unik = $acak . $nama_file;

    // Apabila gambar tidak diganti
    if (empty($lokasi_file)) {
      mysql_query("UPDATE orders SET alamat_kirim = '$_POST[alamat_kirim]' WHERE id_orders = '$_POST[id]'");
      header('location:../../akses.php?module=tampilorder');
    } else {
      $data_gambar = mysql_query("SELECT gambar FROM orders WHERE id_orders='$_POST[id]'");
      $r = mysql_fetch_array($data_gambar);
      @unlink('../../../img_produk/' . $r['gambar']);
      @unlink('../../../img_produk/' . 'small_' . $r['gambar']);
      UploadImage($nama_file_unik, '../../../img_produk/', 300, 120);
      watermark_image('../../../img_produk/' . $nama_file_unik);

      mysql_query("UPDATE orders SET alamat_kirim = '$_POST[alamat_kirim]', gambar = '$nama_file_unik' WHERE id_orders = '$_POST[id]'");

      header('location:../../akses.php?module=tampilorder');
    }
  }

  $iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  $kepada = "$iden[email]";
  $judul = "Baru saja ada Konfirmasi Order di $iden[nama_website]";
  $pesan = "Baru saja ada Konfirmasi Order di $iden[nama_website]\n";
  $pesan .= "Cek Order di Administrator: $iden[url]/terasadmin";
  mail($kepada, $judul, $pesan, "From: $iden[email]\n Content-type:text/html\r\n");
}
