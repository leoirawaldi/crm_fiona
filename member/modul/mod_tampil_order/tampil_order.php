<style>
	.ul-star {
		margin: 0;
		padding: 0;
	}

	.li-star-off {
		list-style-type: none;
		display: inline-block;
		color: #F0F0F0;
		text-shadow: 0 0 1px #666666;
		font-size: 23px;
	}

	.li-star {
		cursor: pointer;
		list-style-type: none;
		display: inline-block;
		color: #F0F0F0;
		text-shadow: 0 0 1px #666666;
		font-size: 23px;
	}

	.highlight-star,
	.selected {
		color: #F4B30A;
	}

	.ul-star {
		margin: 0;
		padding: 0;
	}

	.li-star-off {
		list-style-type: none;
		display: inline-block;
		color: #F0F0F0;
		text-shadow: 0 0 1px #666666;
		font-size: 23px;
	}

	.li-star {
		cursor: pointer;
		list-style-type: none;
		display: inline-block;
		color: #F0F0F0;
		text-shadow: 0 0 1px #666666;
		font-size: 23px;
	}

	.highlight-star,
	.selected {
		color: #F4B30A;
	}
</style>

<script>
	function highlightStar(obj, id) {
		removeHighlight(id);
		$('#rate-' + id + ' li').each(function(index) {
			$(this).addClass('highlight-star');
			if (index == $('#rate-' + id + ' li').index(obj)) {
				return false;
			}
		});
	}

	// event yang terjadi pada saat kita mengarahkan kursor kita ke sebuah object
	function removeHighlight(id) {
		$('#rate-' + id + ' li').removeClass('selected');
		$('#rate-' + id + ' li').removeClass('highlight-star');
	}

	function addRating(obj, id) {
		$('#rate-' + id + ' li').each(function(index) {
			$(this).addClass('selected');
			$('#rate-' + id + ' #rating').val((index + 1));
			if (index == $('#rate-' + id + ' li').index(obj)) {
				return false;
			}
		});
	}

	function resetRating(id) {
		if ($('#rate-' + id + ' #rating').val() != 0) {
			$('#rate-' + id + ' li').each(function(index) {
				$(this).addClass('selected');
				if ((index + 1) == $('#rate-' + id + ' #rating').val()) {
					return false;
				}
			});
		}
	}
</script>
<?php
//Mencegah direct akses
$pathfile = '../config/authentication_kustomer.php';
if (!file_exists($pathfile)) {
	//echo"<meta http-equiv='refresh' content='0;url=www.domainanda.com/index.php'>";
	include "index.php";
}

$aksi = "modul/mod_tampil_order/aksi_tampil_order.php";
session_start();
$user = $_SESSION[namauser];

switch ($_GET[act]) {
	default:


		// PESAN INPUT
		if (isset($_GET['msg']) && $_GET['msg'] == 'insert') {
			echo "<div class='alert alert-success'>
	<button data-dismiss='alert' class='close' type='button'>x</button>
	<strong>Anda berhasil</strong> menambahkan Kustomer.
	</div>";
		}


		// PESAN UPDATE
		elseif (isset($_GET['msg']) && $_GET['msg'] == 'update') {
			echo " <div class='alert alert-info'>
	<button data-dismiss='alert' class='close' type='button'>x</button>
	<strong>Anda berhasil</strong> meng-update Kustomer.
	</div>";
		}

		// PESAN HAPUS
		elseif (isset($_GET['msg']) && $_GET['msg'] == 'delete') {
			echo "
	<div class='alert alert-error'>
	<button data-dismiss='alert' class='close' type='button'>x</button>
	<strong>Anda berhasil</strong> menghapus Kustomer.
	</div>";
		}


		echo "  
	<div class='workplace'>
	
	<div class='row-fluid'>
	<div class='span12'>                    
	<div class='head'>
	<div class='isw-grid'></div>
	<h1>Order Anda</h1>   
	
	<div class='clear'></div>
	</div>
	<div class='block-fluid table-sorting'>
	<table cellpadding='0' cellspacing='0' width='100%' class='table' id='tSortable'>
	
	<thead>
	<tr>
	<th><center>No. Order</center></th>
	<th>Tgl. Order</th>
	<th>Jam</th>
	<th>Pembayaran Ke</th>
	<th>Pembayaran</th>
	<th>Status</th>
	<th>Aksi</th>
	</tr>
	</thead>";

		$p      = new Paging;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$tampil = mysql_query("SELECT * FROM orders LEFT OUTER JOIN mod_bank ON (orders.id_bank=mod_bank.id_bank) WHERE orders.id_kustomer='$user'  ORDER BY id_orders DESC LIMIT $posisi,$batas");

		$no = 1;
		while ($r = mysql_fetch_array($tampil)) {
			if ($r[status_order] == 'Dikirim') {
				$status = 'Tuntas';
			} elseif ($r[status_order] == 'Lunas') {
				$status = 'Pembayaran Lunas';
			} elseif ($r[status_order] == 'Baru' and $r[pembayaran] == '') {
				$status = 'Segera Lakukan Pembayaran';
			} elseif ($r[status_order] == 'Baru' and $r[pembayaran] != '') {
				$status = 'Pembayaran Sedang dikonfirmasi';
			} else {
				$status = '';
			}
			$tanggal = tgl_indo($r[tgl_order]);
			if ($no % 2 == 0) {
				$warna = $warnaGenap;
			} else {
				$warna = $warnaGanjil;
			}

			echo "
	<tr> 	  
	<td><center><b>$r[id_orders]</b></center></td>
	<td>$tanggal</td>
	<td>$r[jam_order] Wib</td>
	<td>$r[nama_bank]</td>
	<td>$r[pembayaran]</td>
	
	<td><blink>$status</blink></td>
	
	<td width='8%'>
	<a href=?module=tampilorder&act=detailorder&id=$r[id_orders]>
	<center><img src='images/edit.png' class='tt' title='Baca Order'></center></a>
	</td>  
	
	
	</tr>";

			$no++;
		}

		echo "</table></form>
	<div class='clear'></div>
	</div>
	</div>                                
	</div>            
	<div class='dr'><span></span></div>";


		$jmldata = mysql_num_rows(mysql_query("SELECT * FROM orders LEFT OUTER JOIN mod_bank ON (orders.id_bank=mod_bank.id_bank) WHERE orders.id_kustomer='$user'"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET[halaman], $jmlhalaman);


		break;
		//DETAIL ORDER/////////////////////////////////////////////////////////////////////////////////////////
	case "detailorder":
		$edit = mysql_query("SELECT orders.*, kustomer.alamat, kustomer.kode_pos FROM orders, kustomer WHERE kustomer.id_kustomer=orders.id_kustomer 
	AND id_orders='$_GET[id]' AND orders.id_kustomer='$user' ");
		$r    = mysql_fetch_array($edit);
		$tanggal = tgl_indo($r[tgl_order]);

		if ($r[status_order] == 'Dikirim') {
			$status = 'Proses Order Anda telah tuntas.<br/>Dan barang telah dikiim ke alamat anda.';
		} elseif ($r[status_order] == 'Lunas') {
			$status = 'Pembayaran Lunas';
		} elseif ($r[status_order] == 'Baru' and $r[pembayaran] == '') {
			$status = 'Segera Lakukan Pembayaran';
		} elseif ($r[status_order] == 'Baru' and $r[pembayaran] != '') {
			$status = 'Pembayaran Sedang dikonfirmasi';
		} else {
			$status = '';
		}

		echo "
	<div class='workplace'>
	<div class='row-fluid'>
	
	<div class='span12'>
	<div class='head'>
	<div class='isw-documents'></div>
	<h1>Detail Order </h1>
	<div class='clear'></div>
	</div>
		
	<div class='block-fluid'> ";


		if ($r[status_order] == 'Baru') {
			echo "
	
	<div class='row-form'>
	<a class='btn btn-danger btn-rounded' id=reset-validate-form 
	href=?module=tampilorder&act=konfirmasi&id=$r[id_orders]>KONFIRMASI PEMBAYARAN DI SINI</a>
	</div>";
		}

		if ($r[status_order] == 'Dikirim') {
			echo "
		
		<div class='row-form'>
		<a class='btn btn-primary btn-rounded' id=reset-validate-form 
		href=?module=tampilorder&act=ulasan&id=$r[id_orders]>Berikan ulasan produk</a>
		</div>";
		}

		echo "
	<table cellpadding='0' cellspacing='0' width='100%' class='table'>
	<thead>
	<tr>
	<th><center>No. Order</center></th>
	<th>Tgl. Order</th>
	<th>Jam</th>
	<th>Pembayaran</th>
	<th>Bukti Transfer</th>
	<th>Status</th>
	</tr>
	</thead>
	
	<tr> 	  
	<td><center><b>$r[id_orders]</b></center></td>
	<td>$tanggal</td>
	<td>$r[jam_order]</td>
	<td>$r[pembayaran]</td>
	<td width=50><center>
  <a class='fancybox' rel='group' href='../img_produk/$r[gambar]'>
  <img src='../img_produk/small_$r[gambar]' width=50 class='ttLT' title='Perbesar Gambar'></a>
  </center></td>
	<td>$status</td>
	</tr>
	</table>";

		if ($r[shipping] == 'akun') {

			echo "
	
	<div class='head'>
	<h1>Alamat Pengiriman</h1>
	<div class='clear'></div>
	</div>
	
	<div class='row-form'>
	<div class='span3'>Dikirim ke</div>
	<div class='span9'>: $r[alamat]</div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Kode Pos</div>
	<div class='span9'>: $r[kode_pos]</div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Propinsi</div>
	<div class='span9'>: $r[propinsi_kirim]</div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Kota</div>
	<div class='span9'>: $r[kota_kirim]</div>
	<div class='clear'></div>
	</div>

	<div class='row-form'>
	<div class='span3'>Pengiriman</div>
	<div class='span9'>: $r[kurir]</div>
	<div class='clear'></div>
	</div>";

			$kota = $r[kota];
		} else {
			echo "
	<div class='head'>
	<h1>Alamat Pengiriman</h1>
	<div class='clear'></div>
	</div>
	
	<div class='row-form'>
	<div class='span3'>Dikirim ke</div>
	<div class='span9'>: $r[alamat_kirim]</div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Kode Pos</div>
	<div class='span9'>: $r[kode_pos_kirim]</div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Propinsi</div>
	<div class='span9'>: $r[propinsi_kirim]</div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Kota</div>
	<div class='span9'>: $r[kota_kirim]</div>
	<div class='clear'></div>
	</div>";

			$kota = $r[kota_kirim];
		}

		$sql2 = mysql_query("SELECT * FROM orders_detail, produk 
	WHERE orders_detail.id_produk=produk.id_produk 
	AND orders_detail.id_orders='$r[id_orders]'");

		echo "<div class='head'>
	<h1>Rincian Order Anda</h1>
	<div class='clear'></div>
	</div>";

		echo "
	<table cellpadding='0' cellspacing='0' width='100%' class='table'>
	<thead>
	<tr>
	<th>Produk</th>
	<th>Nama Produk</th>
	<th><center>Jumlah</center></th>
	<th><center>Harga Satuan</center></th>
	<th>Sub Total</th>
	</tr>
	</thead>";

		while ($s = mysql_fetch_array($sql2)) {

			// rumus untuk menghitung subtotal dan total		
			$disc        = ($s[diskon] / 100) * $s[harga];
			$hargadisc   = number_format(($s[harga] - $disc), 0, ",", ".");
			$subtotal    = ($s[harga] - $disc) * $s[jumlah];

			$total       = $total + $subtotal;
			$subtotal_rp =  number_format(($subtotal), 0, ",", ".");
			$total_rp    =  number_format(($total), 0, ",", ".");
			$harga       =  number_format(($s[harga]), 0, ",", ".");

			$subtotalberat = $s[berat] * $s[jumlah]; // total berat per item produk 
			$totalberat  = $totalberat + $subtotalberat; // grand total berat all produk yang dibeli


			echo "
	<tr>
	
	<td width=50><center>
	<a class='fancybox' rel='group' href='../img_produk/$s[gambar]'>
	<img src='../img_produk/$s[gambar]' width=50 class='ttLT'' title='Perbesar Gambar'></a>
	</center></td>  
	
	<td style='vertical-align:middle'>
	<span class='tt' title='Lihat Produk'><b>
	<a class='fancybox' rel='group' href='../img_produk/$s[gambar]' >$s[nama_produk]</a></b></span></td>
	<td style='vertical-align:middle'><center>$s[jumlah]</center></td>
	<td style='vertical-align:middle'><center>Rp. $harga</center></td>
	<td style='vertical-align:middle'>Rp. $subtotal_rp</td>
	</tr>";
		}

		$sql3 = mysql_query("SELECT * FROM orders, kustomer WHERE kustomer.id_kustomer=orders.id_kustomer AND id_orders='$_GET[id]'");
		$r = mysql_fetch_array($sql3);
		//Informasi Pengiriman
		if ($r[shipping] == 'akun') {
			$kota		= $r[kota];
		} else {
			$kota		= $r[kota_kirim];
		}

		$sql = mysql_query("SELECT * FROM orders WHERE id_orders='$_GET[id]' AND status_order='Baru' ORDER BY id_orders DESC");
		$o = mysql_fetch_array($sql);

		$sql_poin = mysql_query("SELECT poin FROM kustomer WHERE id_kustomer = '$r[id_kustomer]'");
		$poin_data = mysql_fetch_array($sql_poin);
		$poin_pelanggan = $poin_data['poin'];

		$ongkos = mysql_fetch_array(mysql_query("SELECT ongkos_kirim FROM kota WHERE nama_kota='$kota'"));
		$ongkoskirim1 = $ongkos[ongkos_kirim];
		$ongkoskirim = $ongkoskirim1 * $totalberat;

		// $grandtotal    = $total + $ongkoskirim; 
		$grandtotal    = $total;
		$ongkoskirim_rp =  number_format(($r['ongkos_kirim']), 0, ",", ".");
		$ongkoskirim1_rp =  number_format(($ongkoskirim1), 0, ",", ".");
		if ($grandtotal > $poin_pelanggan) {
			$grandtotal = $grandtotal - $poin_pelanggan;
		}
		$grandtotal_rp  = number_format(($o['total_bayar_final']), 0, ",", ".");

		echo "
	<tr>
	<td colspan=4 align=right>Total</td><td align=center>Rp. <b>$total_rp</b></td></tr>
	<td colspan=4 align=right>Total Berat</td><td align=center><b>$totalberat</b> ml</td></tr>
	
	<tr><td colspan=4 align=right>Ongkos Kirim</td><td align=center>Rp. <b>$ongkoskirim_rp</b></td></tr>
	<tr bgcolor=#D1CEF4><td colspan=4 align=right style='font-size:16px'><b>Total Keseluruhan</b></td><td align=right style='font-size:16px'>
	Rp. <b>$grandtotal_rp</b></td></tr>
	
	</table>
	<div class='clear'></div>
	
	<div class='row-form'>
	<a class='btn btn-danger btn-rounded' id=reset-validate-form href='?module=tampilorder'>Kembali</a>
	
	</div>
	</div>
	</div>                                
	</div>            
	<div class='dr'><span></span></div>";

		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		break;
		//Ulasan ORDER/////////////////////////////////////////////////////////////////////////////////////////
	case "ulasan":
		$edit = mysql_query("SELECT orders.*, kustomer.alamat, kustomer.kode_pos FROM orders, kustomer WHERE kustomer.id_kustomer=orders.id_kustomer 
	AND id_orders='$_GET[id]' AND orders.id_kustomer='$user' ");
		$r = mysql_fetch_array($edit);
		$sql2 = mysql_query("SELECT * FROM orders_detail, produk 
	WHERE orders_detail.id_produk=produk.id_produk 
	AND orders_detail.id_orders='$r[id_orders]'");

		echo "
<div class='workplace'>
<div class='row-fluid'>

<div class='span12'>
<div class='head'>
<div class='isw-documents'></div>
<h1>Ulasan Produk </h1>
<div class='clear'></div>
</div>
	
<div class='block-fluid'> 
<div class='row-form'>
<form method='GET' action=''>
<input type='hidden' name='module' value='tampilorder'>
<input type='hidden' name='act' value='updateulasan'>
<input type='hidden' name='id' value='$r[id_orders]'>
	<table cellpadding='0' cellspacing='0' width='100%' class='table'>
	<thead>
	<tr>
	<th>Produk</th>
	</tr>
	</thead>
	<tbody>";
		$no = 0;
		$Rating = 0;

		while ($s = mysql_fetch_array($sql2)) {
			$Rating = $s['rate'];
			++$no;
			echo "
<tr>

<td width=50 style=vertical-align:middle>
<a class='fancybox' rel='group' href='../img_produk/$s[gambar]'>
<img src='../img_produk/$s[gambar]' width=50 class='ttLT'' title='Perbesar Gambar'>&nbsp;&nbsp;&nbsp;&nbsp; $s[nama_produk]</a> </td>
</tr>
<tr>
<td>
<input type='hidden' name='$s[id_produk]' id='rating' value=''>
                                                    <div id='rate-$no'>
                                                        <input type='hidden' name='rating_$s[id_produk]' id='rating' value=''>
                                                        <ul class='ul-star' onMouseOut='resetRating($no)'>";

			for ($i = 1; $i <= 5; $i++) {
				if ($i <= $Rating) {
					$selected = 'selected';
				} else {
					$selected = '';
				}
				echo "
                                                                <li class='li-star $selected' onmouseover='highlightStar(this, $no)' onmouseout='removeHighlight($no)' onClick='addRating(this,$no)'>&#9733;</li>";
			}
			echo " 
                                                        </ul>
                                                    </div>
<textarea rows='2' placeholder='Berikan ulasan terhadap produk ini' name='$s[id_produk]'>$s[ulasan]</textarea>
</td>
</tr>";
		}
		echo "
			<tr>
			<td>
			<button type='submit' class='btn btn-primary'>Kirim</buton>
			</td>
			</tr>
	</tbody>
	</table>
	</form>
</div>
</div>
	</div>                                
	</div>            
	<div class='dr'><span></span></div>";

		break;
		//Ulasan ORDER/////////////////////////////////////////////////////////////////////////////////////////
	case "updateulasan":
		$edit = mysql_query("SELECT orders.*, kustomer.alamat, kustomer.kode_pos FROM orders, kustomer WHERE kustomer.id_kustomer=orders.id_kustomer 
AND id_orders='$_GET[id]' AND orders.id_kustomer='$user' ");
		$r = mysql_fetch_array($edit);
		$sql2 = mysql_query("SELECT * FROM orders_detail, produk 
WHERE orders_detail.id_produk=produk.id_produk 
AND orders_detail.id_orders='$r[id_orders]'");

		while ($s = mysql_fetch_array($sql2)) {
			$id_produk = $s['id_produk'];
			$rate = $_GET["rating_$id_produk"];
			$ulasan = $_GET[$s['id_produk']];

			//update
			$edit_ulasan = mysql_query("UPDATE  orders_detail set rate='" . $rate . "', ulasan ='" . $ulasan . "' WHERE id_orders='$r[id_orders]' and id_produk='$s[id_produk]'");
		}
		echo "<script>document.location.assign('akses.php?module=tampilorder&act=detailorder&id=" . $r['id_orders'] . "')</script>";
		exit;

		break;
		//konfrimasi pembayaran///////////////////////////////////////////////////////////////////////
	case "konfirmasi";
		//tampilkan order
		$sql = mysql_query("SELECT * FROM orders LEFT OUTER JOIN mod_bank ON (orders.id_bank=mod_bank.id_bank) WHERE id_orders='$_GET[id]'");
		$r = mysql_fetch_array($sql);

		//mencegah melakukan konfirmasi ulang pada saat status order Lunas atau Dikirim
		if ($r[status_order] == 'Lunas' or $r[status_order] == 'Dikirim') {
			echo "<script>document.location.href='javascript:history.go(-1)'</script>";
			exit;
		}

		// tampilkan rincian harga produk yang di order
		$sql2 = mysql_query("SELECT * FROM orders_detail, produk 
	WHERE orders_detail.id_produk=produk.id_produk 
	AND orders_detail.id_orders='$_GET[id]'");

		while ($s = mysql_fetch_array($sql2)) {

			// rumus untuk menghitung subtotal dan total		
			$disc        = ($s[diskon] / 100) * $s[harga];
			$hargadisc   = number_format(($s[harga] - $disc), 0, ",", ".");
			$subtotal    = ($s[harga] - $disc) * $s[jumlah];

			$total       = $total + $subtotal;
			$subtotal_rp =  number_format(($subtotal), 0, ",", ".");
			$total_rp    =  number_format(($total), 0, ",", ".");
			$harga       =  number_format(($s[harga]), 0, ",", ".");

			$subtotalberat = $s[berat] * $s[jumlah]; // total berat per item produk 
			$totalberat  = $totalberat + $subtotalberat;
		}

		//Tampil kota kustomer
		$sql3 = mysql_query("SELECT * FROM kustomer WHERE id_kustomer='$r[id_kustomer]'");
		$r3 = mysql_fetch_array($sql3);
		//Informasi Pengiriman
		if ($r[shipping] == 'akun') {
			$kota		= $r3[kota];
		} else {
			$kota		= $r[kota_kirim];
		}

		$sql = mysql_query("SELECT * FROM orders WHERE id_orders='$_GET[id]' AND status_order='Baru' ORDER BY id_orders DESC");
		$o = mysql_fetch_array($sql);

		//Menghitung Biaya Pengiriman
		$ongkos = mysql_fetch_array(mysql_query("SELECT ongkos_kirim FROM kota WHERE nama_kota='$kota'"));
		$ongkoskirim1 = $ongkos[ongkos_kirim];
		$ongkoskirim = $ongkoskirim1 * $totalberat;

		$sql_poin = mysql_query("SELECT poin FROM kustomer WHERE id_kustomer = '$r[id_kustomer]'");
		$poin_data = mysql_fetch_array($sql_poin);
		$poin_pelanggan = $poin_data['poin'];

		// $grandtotal    = $total + $ongkoskirim; 
		$grandtotal    = $total;
		$ongkoskirim_rp =  number_format(($ongkoskirim), 0, ",", ".");
		$ongkoskirim1_rp =  number_format(($ongkoskirim1), 0, ",", ".");
		if ($grandtotal > $poin_pelanggan) {
			$grandtotal = $grandtotal - $poin_pelanggan;
		}

		$grandtotal_rp  = number_format(($o['total_bayar_final']), 0, ",", ".");
		$iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));

		//mengisi combobox
		$pilihan_transfer = array($iden[rekening],);
		$transfer = '';
		foreach ($pilihan_transfer as $status) {
			$transfer .= "<option value=$status>$status</option>\r\n";
		}

		echo "
	<div class='workplace'>
	<div class='row-fluid'>
	
	<div class='span12'>
	<div class='head'>
	<div class='isw-documents'></div>
	<h1>Konfirmasi Pembayaran</h1>
	<div class='clear'></div>
	</div>
		
	<div class='block-fluid'>
	<form method=POST enctype='multipart/form-data'  action='$aksi?module=konfirmasi&act=update' class=form>

	<input type=hidden name=id value=$r[id_orders]> 
	
	<div class='row-form'>
	<div class='span3'>No Order</div>
	<div class='span9'>$_GET[id]</div>
	<input type=hidden name=noorder value='$_GET[id]'>
	<div class='clear'></div>
	</div>    
	
	
	<div class='row-form'>
	<div class='span3'>Tgl Pembayaran</div>
	<div class='span9'><input type=date name=tglbayar></div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Pembayaran Ke</div>
	<div class='span9'>
	<select name='nama_bank' id='s2_2'>";
		$tampil = mysql_query("SELECT * FROM mod_bank ORDER BY nama_bank");
		if ($r[id_bank] == 0) {
			echo "<option value=0 selected>Pilih Bank</option>";
		}
		while ($w = mysql_fetch_array($tampil)) {
			if ($r[id_bank] == $w[id_bank]) {
				echo "<option value=$w[id_bank] selected>$w[nama_bank]</option>";
			} else {
				echo "<option value=$w[id_bank]>$w[nama_bank]</option>";
			}
		}
		echo "</select> </div><div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Total Biaya</div>
	<div class='span9'><input type=text name=besarbayar value='Rp. $grandtotal_rp'></div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Bank Transfer</div>
	<div class='span9'><input type=text name=namabank></div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>No. Rekening</div>
	<div class='span9'><input type=text name=norekening></div>
	<div class='clear'></div>
	</div>    
	
	<div class='row-form'>
	<div class='span3'>Atas Nama</div>
	<div class='span9'><input type=text name=nama></div>
	<div class='clear'></div>
	</div>

	
   
  	<div class='row-form'>
	<div class='span3'>Bukti</div>
	<div class='span9'><input type=file name=fupload></div>
	<div class='clear'></div>
	</div>
	
	
	<div class='row-form'>
	<a class='btn btn-danger btn-rounded' id=reset-validate-form href='?module=tampilorder'>Batalkan</a>
	<input type='submit' name=TerasKreasi'  class='btn' value='Kirim Konfirmasi' style='height:30px;'>
	</div>
	
	</form>
	</div></div></div>";


		break;
}
