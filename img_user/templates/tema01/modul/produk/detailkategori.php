  
  
  <div class="content-wrap">
				
  <!--================= SEMUA PRODUK ========================-->
  <div id="works-container">
  
  <?php 
  $p      = new KategoriProduk;
  $batas  = 12;
  $posisi = $p->cariPosisi($batas);
  
  $sql   = "SELECT * FROM produk WHERE id_kategori='".$val->validasi($_GET['id'],'sql')."' 
  ORDER BY id_produk DESC LIMIT $posisi,$batas";		 

  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));  

  $hasil = mysql_query($sql);
  $jumlah = mysql_num_rows($hasil);
	
  if ($jumlah > 0){
  while($r=mysql_fetch_array($hasil)){
  
  include "$f[folder]/modul/harga/diskon_stok3.php";

  echo "  
  <div class='element sales da-thumbs item' data-category='sales'>
  <div class='product-thumb-hover'>
  <section>
  <img src='img_produk/small_$r[gambar]' alt=''>
 
  <article class='da-animate da-slideFromRight' style='display: block;'>
  <h3>$r[nama_produk]</h3>
  <p>
  <a href='produk-$r[id_produk]-$r[produk_seo].html' class='link tip' title='Lihat Detail'></a>&nbsp;
  $tombol&nbsp;&nbsp;
  <a href='img_produk/$r[gambar]' rel='prettyPhoto[mixed]' class='zoom tip' title='Zoom' ></a></p>
  </article>
  </section>
  </div>
  
  <section class='right'>
  <h3><a href='produk-$r[id_produk]-$r[produk_seo].html'>$r[nama_produk]</a></h3>
  $divharga
  </section>
  
  </div>";}
  
  $jmldata     = mysql_num_rows(mysql_query("SELECT * FROM produk WHERE id_kategori='".$val->validasi($_GET['id'],'sql')."'"));
  $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
  $linkHalaman = $p->navHalaman($_GET[halkategori], $jmlhalaman);						
				  
  echo "
  <ul id='pagination'>$linkHalaman</ul>";}
  
  
  else{
  echo " 
  <br/><h4>Belum ada produk pada Kategori <span class='text-orange'>$n[nama_kategori].</span></h4>";}

  ?>		   
  </div>
 
  <!--================= AKHIR REKOMENDASI PRODUK ========================-->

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
			