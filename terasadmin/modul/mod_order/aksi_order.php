<?php
include "../../../config/authentication_users.php";
session_start();
include "../../../config/koneksi.php";

$module = $_GET['module'];
$act = $_GET['act'];
$id = $_POST['id'];
$status = $_POST['status_order'];

// Update status order
if ($module == 'order' && $act == 'update') {
	// Baca status order
	$cek = mysql_query("SELECT * FROM orders WHERE id_orders = '$id'");
	$rcek = mysql_fetch_array($cek);
	$rstatus = $rcek['status_order'];

	$query = mysql_query("UPDATE orders SET status_order='$status' WHERE id_orders='$id'");
	if (!$query) {
		echo "Update Status gagal!<br/>";
		echo "<a href=javascript:history.go(-1)>Kembali</a>";
	} else {
		// Update Jmlh beli dan stok produk dimana status awal = baru dan isi post status <> baru
		if ($rstatus == 'Baru' && $status != 'Baru') {
			// Menghitung Jumlah beli di order detail
			$sql = mysql_query("SELECT * FROM orders_detail WHERE id_orders='$id'");

			while ($r = mysql_fetch_array($sql)) {
				$jumlah = $r['jumlah'];

				// Tampil produk
				$sql2 = mysql_query("SELECT * FROM produk WHERE id_produk='$r[id_produk]'");
				$r2 = mysql_fetch_array($sql2);

				$jmlhbeli = $r2['dibeli'] + $jumlah;
				if ($r2['stok'] > 0) {
					$stok = $r2['stok'] - $jumlah;
				} else {
					$stok = 0;
				}

				// Update Jmlh beli dan stok produk  
				$query2 = mysql_query("UPDATE produk SET stok = '$stok', dibeli = '$jmlhbeli' WHERE id_produk = '$r2[id_produk]'");
			}

			if (!$query2) {
				echo "Update Jmlh beli dan stok produk gagal!<br/>";
				echo "<a href=javascript:history.go(-1)>Kembali</a>";
			} else {
				// Update poin pelanggan jika status berubah menjadi Lunas atau Dikirim
				if ($status == 'Lunas') {
					// Dapatkan total harga dari order dengan JOIN
					$sql_order = mysql_query("
						SELECT 
							od.jumlah,
							p.harga,
							p.diskon
						FROM 
							orders_detail od
						JOIN 
							produk p ON od.id_produk = p.id_produk
						WHERE 
							od.id_orders = '$id'
					");

					if (!$sql_order) {
						die("Query Error: " . mysql_error());
					}

					$totalHarga = 0;

					while ($order = mysql_fetch_array($sql_order)) {
						$diskonPersen = $order['diskon'];
						$harga = $order['harga'];
						$diskon = $harga * ($diskonPersen / 100);

						// Harga setelah diskon
						$hargaSetelahDiskon = $harga - $diskon;

						// Hitung total harga
						$totalHarga += $hargaSetelahDiskon * $jumlah;
					}

					// Debugging
					echo "Total Harga: Rp. " . number_format($totalHarga, 2, ',', '.') . "<br/>";

					// Hitung poin tambahan
					$poinTambahan = $totalHarga * 0.1;

					// Debugging
					echo "Poin Tambahan: Rp. " . number_format($poinTambahan, 2, ',', '.') . "<br/>";

					// Dapatkan poin pelanggan saat ini
					$id_kustomer = $rcek['id_kustomer'];
					$sql_kustomer = mysql_query("SELECT poin FROM kustomer WHERE id_kustomer = '$id_kustomer'");
					$kustomer = mysql_fetch_array($sql_kustomer);
					$currentPoin = $kustomer['poin'];

					// Jika poin saat ini NULL, inisialisasi ke 0
					if (is_null($currentPoin)) {
						$currentPoin = 0;
					}

					// Update poin pelanggan
					$newPoin = $currentPoin + $poinTambahan;
					$updatePoinQuery = mysql_query("UPDATE kustomer SET poin = $newPoin WHERE id_kustomer = '$id_kustomer'");

					if (!$updatePoinQuery) {
						echo "Update Poin gagal: " . mysql_error() . "<br/>";
					} else {
						echo "Update Poin berhasil. Total poin baru: " . number_format($newPoin, 2, ',', '.') . "<br/>";
					}
				}

				header('location:../../media.php?module=' . $module);
			}
		} else {
			header('location:../../media.php?module=' . $module);
		}
	}
}

// Hapus terpilih //////////////////////////////////////////////////////
elseif ($module == 'order' && $act == 'hapussemua') {
	if (isset($_POST['cek'])) {
		foreach ($_POST['cek'] as $cek => $num) {
			mysql_query("DELETE FROM orders WHERE id_orders=$num");
			header('location:../../media.php?module=' . $module . '&msg=delete');
		}
	} else {
		header('location:../../media.php?module=' . $module . '&msg=delete');
	}
}
