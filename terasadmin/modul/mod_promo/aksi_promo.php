<?php

session_start();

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

    // Hapus promo
    if ($module == 'promo' and $act == 'hapus') {
        $data = mysql_fetch_array(mysql_query("SELECT gambar FROM promo WHERE id_promo='$_GET[id]'"));
        if ($data['gambar'] != '') {
            mysql_query("DELETE FROM promo WHERE id_promo='$_GET[id]'");
            unlink("../../../img_promo/$_GET[namafile]");
        } else {
            mysql_query("DELETE FROM promo WHERE id_promo='$_GET[id]'");
        }
        header('location:../../media.php?module=' . $module . '&msg=delete');
    }

    // Hapus promo terpilih
    elseif ($module == 'promo' and $act == 'hapussemua') {
        if (isset($_POST['cek'])) {
            foreach ($_POST['cek'] as $cek => $num) {
                $data = mysql_fetch_array(mysql_query("SELECT gambar FROM promo WHERE id_promo=$num"));
                if ($data['gambar'] != '') {
                    unlink("../../../img_promo/$data[gambar]");
                }
                mysql_query("DELETE FROM promo WHERE id_promo=$num");
            }
            header('location:../../media.php?module=' . $module . '&msg=delete');
        } else {
            header('location:../../media.php?module=' . $module . '&msg=delete');
        }
    }

    // Input promo
    elseif ($module == 'promo' and $act == 'input') {
        $lokasi_file = $_FILES['fupload']['tmp_name'];
        $tipe_file = $_FILES['fupload']['type'];
        $nama_file = $_FILES['fupload']['name'];
        $acak = rand(1, 99);
        $nama_file_unik = $acak . $nama_file;


        // Apabila ada gambar yang diupload
        if (!empty($lokasi_file)) {
            UploadPromo($nama_file_unik, '../../../img_promo/', 300, 120);

            mysql_query("INSERT INTO promo(judul_promo,
                                           tanggal_promo,
                                           gambar,
                                           status) 
                                    VALUES('$_POST[judul_promo]',
                                           '$_POST[tanggal_promo]',
                                           '$nama_file_unik',
                                           '$_POST[status]')");
            header('location:../../media.php?module=' . $module . '&msg=insert');
        } else {
            mysql_query("INSERT INTO promo(judul_promo,
                                           tanggal_promo,
                                           status) 
                                    VALUES('$_POST[judul_promo]',
                                           '$_POST[tanggal_promo]',
                                           '$_POST[status]')");
            header('location:../../media.php?module=' . $module . '&msg=insert');
        }
    }

    // Update promo
    elseif ($module == 'promo' and $act == 'update') {
        $lokasi_file = $_FILES['fupload']['tmp_name'];
        $tipe_file = $_FILES['fupload']['type'];
        $nama_file = $_FILES['fupload']['name'];
        $acak = rand(1, 99);
        $nama_file_unik = $acak . $nama_file;


        // Apabila gambar tidak diganti
        if (empty($lokasi_file)) {
            mysql_query("UPDATE promo SET judul_promo = '$_POST[judul_promo]',
                                          tanggal_promo = '$_POST[tanggal_promo]',
                                          status = '$_POST[status]'
                                    WHERE id_promo   = '$_POST[id]'");
            header('location:../../media.php?module=' . $module . '&msg=update');
        } else {
            $data_gambar = mysql_query("SELECT gambar FROM promo WHERE id_promo='$_POST[id]'");
            $r = mysql_fetch_array($data_gambar);
            @unlink('../../../img_promo/' . $r['gambar']);

            UploadPromo($nama_file_unik, '../../../img_promo/', 300, 120);

            mysql_query("UPDATE promo SET judul_promo = '$_POST[judul_promo]',
                                          tanggal_promo = '$_POST[tanggal_promo]',
                                          status = '$_POST[status]',
                                          gambar = '$nama_file_unik'
                                    WHERE id_promo   = '$_POST[id]'");
            header('location:../../media.php?module=' . $module . '&msg=update');
        }
    }
}
