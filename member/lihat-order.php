	<div class='secondary_page_wrapper'>
		<div class='container'>
			<br /><br />
			<section class='section_offset'>





				<!--========= LIHAT ORDER ================================================-->
				<?php
				$pathfile = 'config/authentication_kustomer.php';
				if (file_exists($pathfile)) {
					include "$pathfile";
				} else {
					include "../" . $pathfile;
				}

				session_start();
				$warnaGenap = '#a0ffa4';
				$warnaGanjil = '#e7ffe8';

				$sql = mysql_query("SELECT * FROM orders WHERE id_kustomer='$_SESSION[namauser]' 
	AND status_order='Baru' ORDER BY id_orders DESC LIMIT 2") or die(mysql_error());
				$count = mysql_num_rows($sql);

				if ($count > 0) {

					echo "<h1>Data & Detail Order Anda</h1>	
	<p class='title-desc' style='margin-top:-15px'>Data order sesuai dengan traksaksi yang telah anda lakukan.</p>
	<br/>
	
	<h4><span class='warnalatar'>Data order anda sebagai berikut:</span></h4>
	<section class='section_offset'>
	<div class='theme_box'>";

					while ($r = mysql_fetch_array($sql)) {
						$tgl_order = tgl_indo($r[tgl_order]);
						$tampil = mysql_query("SELECT * FROM kustomer WHERE id_kustomer='$r[id_kustomer]'");
						$r2 = mysql_fetch_array($tampil);

						echo "
	<table class='table_type_1 shopping_cart_table'>
	<tr>			
	<td style='padding-bottom:10px'>Nomor Order</td>
	<td style='padding-bottom:10px' width='5%'>:</td>
	<td style='padding-bottom:10px'><span class='angkapoint'><b>$r[id_orders]</b></span> 
	<span class style=\"color:#999;font-size:11px;float:right;margin-left:50px;\">
	*(Catat nomor order untuk konfirmasi pembayaran)</span></td>
	</tr>		
	
	<tr>			
	<td style='padding-bottom:10px'>Tanggal Order</td>
	<td style='padding-bottom:10px' width='5%'>:</td>
	<td style='padding-bottom:10px'><b>$tgl_order</b></td>
	</tr>			
	<table><br/>";


						// if ($r[shipping]== 'akun'){
						// echo "<h4>Barang dikirim ke alamat :</h4>";

						// $alamat	= $r2[alamat];
						// $kodepos	= $r2[kode_pos];
						// $propinsi	= $r2[propinsi];
						// $kota		= $r2[kota];}

						// else{
						// $alamat	 = $r[alamat_kirim];
						// $kodepos	= $r[kode_pos_kirim];
						// $propinsi	= $r[propinsi_kirim];
						// $kota		= $r[kota_kirim];}

						// echo "
						// <table style='width: 100%;' border='1'>
						// <tr><td>Alamat</td><td width='5%'>:</td><td> <b>$alamat</b></td></tr>
						// <tr><td>Kode Pos</td><td width='5%'>:</td><td><b>$kodepos</b></td></tr>
						// <tr><td>Propinsi</b></td><td width='5%'>:</td><td><b>$propinsi</b></td></tr>
						// <tr><td>Kota</td><td wtdth='5%'>:</td><td> <b>$kota</b></td></tr>
						// </table>
						echo "
	</div>
	</section>";


						$daftarproduk = mysql_query("SELECT * FROM orders_detail,produk 
	WHERE orders_detail.id_produk=produk.id_produk 
	AND id_orders='$r[id_orders]'");


						echo "
	<h3>Order Anda:</h3>  
	<div class='table_wrap'>
	
	<table class='table_type_1 shopping_cart_table' width='100%' cellspacing='10' cellpadding='10'>
	<tr>
	<th style='border-bottom:1px solid #EC5054; padding: 5px'><center><b>Produk</b></center></th>
	<th style='border-bottom:1px solid #EC5054; padding: 5px' class='name'><b>Nama Produk</b></th>
	<th style='border-bottom:1px solid #EC5054; padding: 5px' class='quantity'><center><b>Quantity</b></center></th>
	<th style='border-bottom:1px solid #EC5054; padding: 5px' class='price'><center><b>Harga/item</b></center></th>
	<th style='border-bottom:1px solid #EC5054; padding: 5px' class='total'><center><b>Sub Total</b></center></th>
	</tr>
	</thead>
	<tbody>";

						$total = '';
						$no = 1;
						while ($d = mysql_fetch_array($daftarproduk)) {

							// rumus untuk menghitung subtotal dan total		
							$disc        = ($d[diskon] / 100) * $d[harga];
							$hargadisc   = number_format(($d[harga] - $disc), 0, ",", ".");
							$subtotal    = ($d[harga] - $disc) * $d[jumlah];

							$total       = $total + $subtotal;
							$subtotal_rp =  number_format(($subtotal), 0, ",", ".");
							$total_rp    =  number_format(($total), 0, ",", ".");
							$harga       =  number_format(($d[harga]), 0, ",", ".");

							$subtotalberat = $d[berat] * $d[jumlah]; // total berat per item produk 
							$totalberat  = $totalberat + $subtotalberat; // grand total berat all produk yang dibeli

							if ($no % 2 == 0) {
								$warna = $warnaGenap;
							} else {
								$warna = $warnaGanjil;
							}

							echo "
	<tr>
	
	<td style='vertical-align:middle; border-bottom:1px solid #EC5054; padding: 5px'>
	<center><a class='fancybox' href='img_produk/$d[gambar]' title='$r[nama_produk]'><img width=80 src='img_produk/small_$d[gambar]' alt='TerasKreasi'></a></center>
	</td>
	
	<td style='vertical-align:middle; border-bottom:1px solid #EC5054; padding: 5px'><b>$d[nama_produk]</b></td>
	<td style='vertical-align:middle; border-bottom:1px solid #EC5054; padding: 5px'><center>$d[jumlah]</center></td>
	<td style='vertical-align:middle; border-bottom:1px solid #EC5054; padding: 5px'><center>Rp. $hargadisc</center></td>
	<td style='vertical-align:middle; border-bottom:1px solid #EC5054; padding: 5px'><center>Rp. $subtotal_rp</center></td>
	</tr>";
							$no++;
						}
						$id_kustomer = $_SESSION['namauser']; // Ganti dengan variabel session yang sesuai

						// Ambil data pesanan terbaru
						$sql = mysql_query("SELECT * FROM orders WHERE id_orders='$r[id_orders]' AND status_order='Baru' ORDER BY id_orders DESC");
						$o = mysql_fetch_array($sql);

						// var_dump($o);

						$sql_poin = mysql_query("SELECT poin FROM kustomer WHERE id_kustomer = '$r[id_kustomer]'");
						$poin_data = mysql_fetch_array($sql_poin);
						$poin_pelanggan = $poin_data['poin'];
						$ongkos = mysql_fetch_array(mysql_query("SELECT ongkos_kirim FROM kota WHERE nama_kota='$kota'"));
						$ongkoskirim1 = $ongkos[ongkos_kirim];
						$ongkoskirim = $ongkoskirim1 * $totalberat;

						$grandtotal    = $total + $ongkoskirim;
						$ongkoskirim_rp =  number_format(($ongkoskirim), 0, ",", ".");
						$ongkoskirim1_rp =  number_format(($ongkoskirim1), 0, ",", ".");
						// $grandtotal_rp  = number_format(($grandtotal),0,",",".");
						if ($grandtotal > $poin_pelanggan) {
							$grandtotal = $grandtotal - $poin_pelanggan;
						}
						$grandtotal_rp  = number_format(($o['total_bayar_final']), 0, ",", ".");


						echo "
	</tr>
	<tr>
	<td colspan='4' align='right'>Total</td><td> <span style='float:right'>Rp. $total_rp,-</span></td>
	</tr>
	
	
	<tr>
	<td colspan='4' align='right'>Ongkos Kirim</td><td> <span style='float:right'>Rp. " . number_format($r[ongkos_kirim], 0, ",", ".") . ",-</span></td>
	</tr>
	
	<tr>
	<td colspan='4' align='right'>Total Keseluruhan</td><td> <span style='float:right'>Rp. $grandtotal_rp,-</span></td>
	</tr>
	</tbody>
	</table>
	</div>
	</section>
	
	<div class='section_offset'>
	<div class='table_wrap'>
	<br/>
	</div>
	<br/>
	
	<footer class='bottom_box on_the_sides'>
	<div class='right_side'>
	<a class='button_blue middle_btn' href=member/akses.php?module=tampilorder&act=konfirmasi&id=$r[id_orders] style='border: solid #5B6DCD 5px;
'> KONFIRMASI PEMBAYARAN</a>
	</div>
	</footer>
	<div class='single_link_wrap'>
	<p class='prompt' style='padding: 15px 0 5px 0'>Barang yang anda pesan akan dikirim setelah anda melakukan konfirmasi pembayaran. Apabila Anda tidak melakukan pembayaran dalam 3 (tiga) hari, maka data order Anda akan terhapus (transaksi batal).</p>
	</div>
	
	</div> <hr> ";
					}
				} else {
					echo "<h3>Tidak ada produk yang Anda pesan.</h3>
	<div style='height:300px;'></div>";
				}
				?>
				<!--========= AKHIR LIHAT ORDER ================================================-->



		</div>
	</div>