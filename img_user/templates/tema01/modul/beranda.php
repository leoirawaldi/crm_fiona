
  <!--================= IKLAN POPUP ========================-->
  <?php
  $iklan_popup=mysql_query("SELECT * FROM iklan_popup WHERE aktif='Ya'
  ORDER BY rand() DESC");
  while($b=mysql_fetch_array($iklan_popup )){
  echo "
  <div id='lightbox-banner' style='display: none'>
  <a href='$b[url]'' target='_blank'><img src='img_popup/$b[gambar]' 
  border=0 width=100%></a>
  </div>
  <script src='$f[folder]/js2/jquery.simplemodal.js' type='text/javascript'></script>
  <script type='text/javascript'>
  jQuery(function ($) {
  $('#lightbox-banner').modal();});
  </script>";}
  ?>
  <!--================= AKHIR IKLAN POPUP ========================-->
	
  
  
  <div class="content-wrap">
  <div id="featured">
	
			
  <!--========= HEADER SLIDER ========================-->
  <div class="camera_wrap camera_emboss " id="camera_wrap_1">
					
  <?php
  $header=mysql_query("SELECT * FROM header INNER JOIN kategori ON header.id_kategori=kategori.id_kategori
  ORDER BY id_header DESC LIMIT 12");
  while($b=mysql_fetch_array($header)){

  echo "
  <div data-src='img_header/$b[gambar]'>
  <div class='camera_caption moveFromLeft'>
  <h2>$b[judul]</h2>
  <p>$b[keterangan_gambar]</p>
  <div class='button'>
  <a href='kategori-$b[id_kategori]-$b[kategori_seo].html' >Lihat Koleksi</a>
  </div>
  </div>
  </div>";}
  ?>		
  </div>
  <!--========= AKHIR HEADER SLIDER ========================-->
		
				
  <div style="clear:both; display:block; height:20px"></div>
  </div>
				
  <!--========= SAMBUTAN  ================================-->	  
  <div id="intro">
  <?php
  $sambutan=mysql_query("SELECT * FROM sambutan ORDER BY id_sambutan DESC");
  while($zal=mysql_fetch_array($sambutan)){
  
  echo "
  <h3>$zal[judul]</h3>";
  
  if ($zal[gambar]!=''){
  echo "<img src='img_teraskreasi/small_$zal[gambar]' width=130  border=0 class='zalimage'>
  <p class='prolog'>$zal[isi_sambutan]</p>";}
  
  else{						
  echo "<p>$zal[isi_sambutan]</p>";}}
  ?>
  </div>
  <!--========= AKHIR SAMBUTAN  ================================-->	  
  
  
  
				
  <div class="container-2">
				
  <!--========= PRODUK TERBARU ================================-->
  <section class="content">
  <div class="list_work">
  <h4>PRODUK TERBARU</h4>
  <ul id="mycarousel" class="jcarousel-skin-tango item da-thumbs">
  <?php 
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  $sql=mysql_query("SELECT * FROM produk WHERE headline='Y' AND diskon='0' ORDER BY id_produk DESC LIMIT 12");
  while ($r=mysql_fetch_array($sql)){
  include "harga/diskon_stok.php";
  $harga = number_format($r[harga],0,",",".");

  echo "
  <li>
  <img src='img_produk/small_$r[gambar]' alt='$r[nama_produk]' />
  <span><a href='produk-$r[id_produk]-$r[produk_seo].html'><b>$r[nama_produk]</b></a><br>
  $divharga
  <article class='da-animate da-slideFromRight' style='display: block;'>
  <h3>$r[nama_produk]</h3>
  <p>
  <a href='produk-$r[id_produk]-$r[produk_seo].html' class='link tip' title='Lihat Detail'></a>&nbsp;
  $tombol&nbsp;&nbsp;
  <a href='img_produk/$r[gambar]' rel='prettyPhoto[mixed]' class='zoom tip' title='Zoom' ></a></p>
  </article>
  </li>";}
  ?>
  </ul>
  </div>
  <!--========= AKHIR PRODUK TERBARU ================================-->
						
	
  <!--========= PRODUK DISKON ================================-->
  <div class="list_work list_work2">
  <h4>PRODUK DISKON</h4>
  <ul id="mycarousel" class="jcarousel-skin-tango item da-thumbs">
  <?php 
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  $sql=mysql_query("SELECT * FROM produk WHERE headline='Y' AND diskon ORDER BY id_produk DESC LIMIT 12"); 
  while ($r=mysql_fetch_array($sql)){
  include "harga/diskon_stok.php";
  $harga = number_format($r[harga],0,",",".");

  echo "
  <li>
  <img src='img_produk/small_$r[gambar]' alt='$r[nama_produk]' />
  <span><a href='produk-$r[id_produk]-$r[produk_seo].html'><b>$r[nama_produk]</b></a><br>
  $divharga
  <article class='da-animate da-slideFromRight' style='display: block;'>
  <h3 style='padding-left:10px;padding-right:10px;'>$r[nama_produk]</h3>
  <p>
  <a href='produk-$r[id_produk]-$r[produk_seo].html' class='link tip' title='Lihat Detail'></a>&nbsp;
  $tombol&nbsp;&nbsp;
  <a href='img_produk/$r[gambar]' rel='prettyPhoto[mixed]' class='zoom tip' title='Zoom' ></a></p>
  </article>
  </li>";}
  ?>
  </ul>
  </div>
  </section>
  <!--========= AKHIR PRODUK DISKON ================================-->
					
					
					
					
  <!--========= SIDEBAR ========================-->
  <?php include "$f[folder]/modul/sidebar/sidebar2.php";?>
  <!--========= AKHIR SIDEBAR =================-->			

  
  
  
  <div class="container-2">
  <div style="clear:both; display:block; height:40px"></div>
					

					
  <!--========= TWITTER  ================================-->	  
  <div class="one-third">
  <div class="fb-container ">
 
<div style="width:236px;font-size:8px;text-align:right;"><script type="text/javascript">
document.write(unescape("%3Cscript src='http://twitterforweb.com/twitterbox.js?username=<?php include "terasconfig/tw.php";?>&settings=1,1,3,236,550,fff,0,ffffff,666666,1,1' type='text/javascript'%3E%3C/script%3E"));
</script></div>
 
  </div>
  </div>
  <!--========= AKHIR TWITTER  ================================-->	  
	
				
					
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
					
					
  <div class="ship">
  <a href="#"><img src=<?php echo "$f[folder]/images/service-1.png" ?> width="48" height="48"/></a>
  <h4>Layanan Pelanggan</h4>
  <?php 
  $ym=mysql_query("select * from mod_ym order by id desc");
  while($t=mysql_fetch_array($ym)){
  echo "<span>
  <a href='ymsgr:sendIM?$t[username]'>
  <img src='http://opi.yahoo.com/online?u=$t[username]&amp;m=g&amp;t=1' border='0' height='16' width='64'
  class='tip' title='$t[nama]'></a></span>";}
  ?>
  </div>
		
		
					
  <!--========= NEWSLETTER  ================================-->	  
  <div class="subs">
  <h4>Berlangganan Newsletter</h4>
  <?php
  if($_SERVER['REQUEST_METHOD']=='POST'){
  $email=htmlspecialchars($_POST['email']);
  $mail=explode("@",$email);
  $akun=$mail[1];
  $cek=mysql_num_rows(mysql_query("SELECT * FROM newsletter WHERE email='$email'"));
  $array = array("yahoo.com","ymail.com","yahoo.co.id","rocketmail.com","gmail.com");

  if($cek>0){
  echo "<fieldset><h5 class='subscribes'>Email sudah terdaftar sebelumnya.
  <a href='javascript:history.go(-1);'><input type='button' value='ulangi' class='submit'></a></h5></fieldset>";} 
  
  elseif(!in_array($akun, $array)){
  echo "<fieldset><h5 class='subscribes'>Maaf email yang anda inputkan tidak valid.
  <a href='javascript:history.go(-1);'><input type='button' value='ulangi' class='submit'></a></h5></fieldset>";} 
  
  else {
  mysql_query("INSERT INTO newsletter SET email='$email'");
  echo "<p class style=\"text-align:center;font-size:14px\">Terima kasih telah berlangganan produk kami.</p>";}} 
  
  else {
  echo "
  <form method='post' action='' class='subscribes'>
  <fieldset>
  <input type='text' name='email'  class='subscribe' value='masukan email anda' onBlur='if (this.value == ''){this.value = 'masukan  email anda'; }' onFocus='if (this.value== 'masukan email anda') {this.value = ''; }' />
  <input type='submit' name='submit' value='Daftar' class='submit' />
  </fieldset>
  </form>";}
  ?>  
  </div>
  <!--========= AKHIR NEWSLETTER  ================================-->	  
					
					
  </div>
  </div>
			