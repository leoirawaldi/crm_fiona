<?php
session_start();
error_reporting(1);
include "../../../config/koneksi.php";
include "rupiah.php";
$base_url = $_SERVER['HTTP_HOST'];
$iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan</title>
    <link href="../../css/stylesheets2.css" rel="stylesheet" type="text/css" />
</head>

<body style="background= !important;background-color: #ffffff !important;">
    <div class="container">
        <table class="table table-bordered">
            <tr>
                <td width="200px" style="vertical-align: middle;" rowspan="2" class="p-0">
                    <center><img src="profil.jpg" alt=""></center>
                </td>
                <td align="center" style="vertical-align: middle">
                    <center>
                        <h3 class="mb-0 pb-0"><strong>.:: Laporan Penjualan Toko Fiona Parfume ::.</strong></h3>
                    </center>
                </td>
            </tr>
        </table>
        <hr class="p-0 m-0">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Faktur</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Baca input tanggal yang dikirimkan user
                $mulai = $_POST['thn_mulai'] . '-' . $_POST['bln_mulai'] . '-' . $_POST['tgl_mulai'];
                $selesai = $_POST['thn_selesai'] . '-' . $_POST['bln_selesai'] . '-' . $_POST['tgl_selesai'];

                // Query untuk merelasikan kedua tabel di filter berdasarkan tanggal
                $sql = mysql_query("SELECT orders.id_orders as faktur,DATE_FORMAT(tgl_order, '%d-%m-%Y') as tanggal,
                    produk.nama_produk,jumlah,harga,diskon 
                    FROM orders, orders_detail, produk  
                    WHERE (orders_detail.id_produk=produk.id_produk) 
                    AND (orders_detail.id_orders=orders.id_orders) 
                    AND (orders.status_order='Dikirim') 
                    AND (orders.tgl_order BETWEEN '$mulai' AND '$selesai')");
                $jml = mysql_num_rows($sql);

                if ($jml > 0) {
                    $i = 1;
                    while ($r = mysql_fetch_array($sql)) {

                        $disc      = ($r[diskon] / 100) * $r[harga];
                        $hargadisc = ($r[harga] - $disc);

                        $quantityharga = rp($r[jumlah] * $hargadisc);

                        $hargarp = rp($hargadisc);
                        $faktur = $r[faktur];
                        $total = $total + ($r[jumlah] * $r[harga]);
                        $totqu = $totqu + $r[jumlah];
                        $i++;
                ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $faktur; ?></td>
                            <td><?= $r[tanggal]; ?></td>
                            <td><?= $r[nama_produk]; ?></td>
                            <td><?= $r[jumlah]; ?></td>
                            <td><?= $hargarp; ?></td>
                            <td><?= $quantityharga; ?></td>
                        </tr>
                <?php
                    }
                }
                $tot = rp($total);
                ?>
                <tr>
                    <td colspan="7">Total keseluruhan : <?= $tot; ?></td>
                </tr>
                <tr>
                    <td colspan="7">Jumlah yang terjual : <?= $jml; ?> Produk</td>
                </tr>
                <tr>
                    <td colspan="7">Jumlah yang terjual : <?= $totqu; ?> Produk</td>
                </tr>
            </tbody>
        </table>

        <table width="100%">
            <tr>
                <td width="70%"></td>
                <td>
                    Kisaran, <?= date('d-m-Y,'); ?><br>
                    Diketahui Oleh,
                    <br>
                    <br>
        <img src="code.jpg" alt="" width="41" height="33"><br>
                    <br><span style="border-bottom: 1px solid #000;">Adelina Mandasari</span></br>
                     <span style="border-bottom: 0px solid #000;">Pemilik</span>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>