

 <div class='content-wrap'>	


  <!--========= KERANJANG BELANJA =====================================================================-->
			
  <?php
  $sid = session_id();
  $sql = mysql_query("SELECT * FROM orders_temp, produk 
  WHERE id_session='$sid' AND orders_temp.id_produk=produk.id_produk");
  $ketemu=mysql_num_rows($sql);
  
  if($ketemu < 1){
  
  echo "
  <div style='clear:both; display:block; height:40px'></div>
  <div class='alert yellow_alert'>
  <p>Keranjang Belanja Anda masih kosong. Silahkan Anda <a href='semua-produk.html'>berbelanja</a> terlebih dahulu.</p>
  </div>  
  <div style='clear:both; display:block; height:60px'></div>"; }
		
  else{  
  echo "<div class='container-2'>
  <div style='clear:both; display:block; height:40px'></div>
  <h2>Keranjang Belanja &nbsp;<small> | &nbsp;Your shopping cart</small></h2>
  <form method=post action=aksi.php?module=keranjang&act=update>
					
  <table class='shopping-cart'>
  <tr>
  <th class='image'>Produk</th>
  <th class='name'>Nama Produk</th>
  <th class='model'><center>Berat/kg</center></th>
  <th class='quantity'><center>Quantity</center></th>
  <th class='price'><center>Harga/item</center></th>
  <th class='total'><center>Sub Total</center></th>
  <th class='action'>Hapus</th>
  </tr>";
  
					
  $no=1;
  while($r=mysql_fetch_array($sql)){
  $disc        = ($r[diskon]/100)*$r[harga];
  $hargadisc   = number_format(($r[harga]-$disc),0,",",".");
  $subtotal    = ($r[harga]-$disc) * $r[jumlah];
  $total       = $total + $subtotal;  
  $subtotal_rp =  number_format(($subtotal),0,",",".");
  $total_rp    =  number_format(($total),0,",",".");
  $harga       =  number_format(($r[harga]),0,",",".");    
  
  
  echo "
  <tr>
  <input type=hidden name=id[$no] value=$r[id_orders_temp]>

  <td>
  <a href='img_produk/$r[gambar]' rel='prettyPhoto[mixed]'  title='$r[nama_produk]<br/> 
  <span class style=\"color:#DD430E;font-size:13px;\">Rp. $hargadisc'>
  <center><img width=50 src=img_produk/small_$r[gambar] title='klik untuk memperbesar gambar'></center></a>
  </td>
						
  <td  class='name'>$r[nama_produk]</td>
  <td class='model'><center>$r[berat]</center></td>

  <td class='quantity'><center><select name='jml[$no]' value=$r[jumlah] onChange='this.form.submit()'>";
  for ($j=1;$j <= $r[stok];$j++){
  if($j == $r[jumlah]){
  echo "<option selected>$j</option>";}
  else{
  echo "<option>$j</option>";}}
  echo"</select></center></td>
 
  <td class='price'><center>$hargadisc</center></td>
  <td class='total'><center>$subtotal_rp</center></td>
  
  <td class='remove-update'><a href='aksi.php?module=keranjang&act=hapus&id=$r[id_orders_temp]' class='tip remove' title='Hapus'>
  <img src=$f[folder]/images/remove.png  width=16 height=16 border='0'/></a></td>
  </tr>";
				  
					  
  $no++; } 
  
  echo"  
  </table>
  <div class='contentbox'>
  <div class='alltotal one-half'>
  <table class='alltotal'>
					
    
  <tr>
  <td><span class='extra grandtotal'>Total :</span></td>
  <td><span class='grandtotal'>Rp. $total_rp,-</span></td>
  </tr>
					  
  </table>
					
  <a href='javascript:history.go(-1)'><input type='button' value='Lanjutkan Belanja'></a>
  <a href='selesai-belanja.html'><input type='button' value='CheckOut'></a>
  </div>";
				  
  echo "<div class='catatan'><span class='panah'>&#9658;</span> 
  Total harga ini belum termasuk ongkos kirim<br/> yang akan dihitung saat
  <b>Selesai Belanja</b></div>           
  </div><div style='clear:both; display:block; height:40px'></div></div>"; }
  ?> 
  <!--========= AKHIR KERANJANG BELANJA =====================================================================-->





  <div class="container-2">
  <div style="clear:both; display:block; height:40px"></div>
					
					
  <!--========= PERTANYAAN ================================-->	  
  <div class="one-third first">
  <h4>Ada Pertanyaan?</h4>
  <?php
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  echo "
  <span class='footer_time'>Hari Kerja: $iden[hari_kerja]<br/>Jam: $iden[jam_kerja]</span> 
  <span class='footer_address'>$iden[alamat]</span>
  <span class='footer_phone'>$iden[no_telp]</span> 
  <span class='footer_mail'>$iden[email]</span>";  
  ?>					
  </div>
  <!--========= AKHIR PERTANYAAN ================================-->	  
					
  <!--========= TWITTER  ================================-->	  
  <div class="one-third">
  <div class="fb-container ">
 
<div style="width:236px;font-size:8px;text-align:right;"><script type="text/javascript">
document.write(unescape("%3Cscript src='http://twitterforweb.com/twitterbox.js?username=<?php include "terasconfig/tw.php";?>&settings=1,1,3,236,550,fff,0,ffffff,666666,1,1' type='text/javascript'%3E%3C/script%3E"));
</script></div>
 
  </div>
  </div>
  <!--========= AKHIR TWITTER  ================================-->	  
	
	
  <!--========= FACEBOOK  ================================-->	  
  <div class="one-third">
  <h4><?php include "terasconfig/nama_web.php";?> on Facebook</h4>
  <div class="fb-container ">
  <div class="fb-like-box"
  data-width="320" data-height="300"
  data-href="<?php include "terasconfig/fb.php";?>"
  data-border-color="white" data-show-faces="true"
  data-colorscheme="light"
  data-stream="false" data-header="false">
  </div> </div>
  </div>
  <!--========= AKHIR FACEBOOK  ================================-->	  
					
				
					
  </div>
  <div class="container-2">
  <div style="clear:both; display:block; height:40px"></div>
					
		
					
					
  </div>
  </div>
			
