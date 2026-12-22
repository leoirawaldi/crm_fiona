
  <div class="content-wrap">
  
  <div class="container-2">
  <section class="content">
	
	
  <!--========= SEMUA BLOG ========================-->  
  <?php
  echo " 
  <div id='main' class='fixed box box-common'>
  <div class='content_holder'><br/>";
    
  $p      = new SemuaBlog;
  $batas  =6;
  $posisi = $p->cariPosisi($batas);
  
  $sql=mysql_query("select count(komentar.id_komentar) as jml, judul, judul_seo, jam, 
  blog.id_blog, hari, tanggal, gambar, isi_blog from blog left join komentar 
  on blog.id_blog=komentar.id_blog group by blog.id_blog DESC LIMIT $posisi,$batas");
  while($r=mysql_fetch_array($sql)){
  $tgl = tgl_indo($r[tanggal]);
  $tanggalan=explode(' ', $tgl);
  $baca = $r[dibaca]+1;
  
  mysql_query("UPDATE blog SET dibaca='$baca' where id_blog='".$val->validasi($_GET['id'],'sql')."'");
  
  $komentar = "SELECT * FROM komentar WHERE id_blog= '".$r['id_blog']."'";
  $zalkomentar = mysql_query($komentar);
  $total_komentar = mysql_num_rows($zalkomentar);
	
		
  echo "							
  <div class='entry da-thumbs'>
  <div class='blog-entry'>
  <div class='meta'>
  <span><strong>$tanggalan[0]</strong><small>$tanggalan[1]<br>$tanggalan[2]</small></span>
  </div>";
  
  if ($r['gambar']!=''){
  echo "<a href='blog-$r[id_blog]-$r[judul_seo].html'>
  <img src='img_blog/small_$r[gambar]' alt='$r[judul]'/></a>
  </div>
  <h2><a href='blog-$r[id_blog]-$r[judul_seo].html'>$r[judul]</a></h2>
  <ul>
  <li class='comment'>Komentar: <a href='#'>$total_komentar</a></li>
  </ul>";}
  
							
  $isi_blog =(strip_tags($r[isi_blog])); 
  $isi = substr($isi_blog,0,280); 
  $isi = substr($isi_blog,0,strrpos($isi," ")); 
 
  echo "	
  <p class='teksmarjin'>$isi..</p>
  <span><a href=blog-$r[id_blog]-$r[judul_seo].html>selengkapnya</a></span>
  </div>";}				
						
  $jmldata     = mysql_num_rows(mysql_query("SELECT * FROM blog"));
  $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
  $linkHalaman = $p->navHalaman($_GET[halblog], $jmlhalaman);
			
  echo "
  <ul id='pagination'>$linkHalaman</ul>
  </section>";
  ?>
  <!--========= AKHIR SEMUA BLOG ========================-->  




					
  <!--========= SIDEBAR ========================-->
  <?php include "$f[folder]/modul/sidebar/sidebar3.php";?>
  <!--========= AKHIR SIDEBAR =================-->			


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
			