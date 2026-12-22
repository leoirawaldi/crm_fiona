 
	
  <!--================= REKOMENDASI BLOG ========================-->
  <div id="jsrp_related">
  <a href="#" id="jsrp_related-close">
  <img id="close_btn" src=<?php echo "$f[folder]/images/close_icon.png" ?> width="13" height="13" alt="tutup"/>		
  </a>
		
  <?php  echo "
  <h3 class='related_box_title'>Baca juga lainnya</h3>
  <div class='related_box'>
  <ul>";
  
  $pisah_kata  = explode(",",$d[tag]);
  $jml_katakan = (integer)count($pisah_kata);

  $jml_kata = $jml_katakan-1; 
  $ambil_id = substr($_GET[id],0,2);

  $cari = "SELECT * FROM blog WHERE (id_blog<'$ambil_id') and (id_blog!='$ambil_id') and (" ;
  for ($i=0; $i<=$jml_kata; $i++){
  $cari .= "tag LIKE '%$pisah_kata[$i]%'";
  if ($i < $jml_kata ){
  $cari .= " OR "; }}
  $cari .= ") ORDER BY id_blog DESC LIMIT 3";
  $hasil  = mysql_query($cari);
  while($h=mysql_fetch_array($hasil)){
  
  echo "
  <li class='related_item'>
  <div class='related_image'>
  <a href=blog-$h[id_blog]-$h[judul_seo].html>
  <img width='120' src='img_blog/small_$h[gambar]' alt='$h[judul]'>
  </a>
  </div> 
  <h3><a href=blog-$h[id_blog]-$h[judul_seo].html>$h[judul]</a></h3>
  </li>";}
		
  echo "    
  </ul>
  </div>";	
  ?>
  </div>
  <!--================= AKHIR REKOMENDASI BLOG ========================-->  
 
 
 
 
  <div class='content-wrap'>
  <div class='container-2'>
  <section class='content'>                    	
  <div class='entry'>
						

  <!--========= DETAIL BLOG ========================-->  
  <?php			
  $detail=mysql_query("SELECT * FROM blog,users,kategoriblog WHERE users.username=blog.username 
  AND kategoriblog.id_kategoriblog=blog.id_kategoriblog AND id_blog='".$val->validasi($_GET['id'],'sql')."'");
  $d   = mysql_fetch_array($detail);
  $tgl = tgl_indo($d[tanggal]);
  $baca = $d[dibaca]+1;
  
  $komentar = "SELECT * FROM komentar WHERE id_blog= '".$d['id_blog']."'";
  $zalkomentar = mysql_query($komentar);
  $total_komentar = mysql_num_rows($zalkomentar);
						
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));


  echo "
  <h2>$d[judul]</h2>
  <ul>
  <li class='post'>Ditulis: <a href='#'>$d[nama_lengkap]</a>, $d[hari], $tgl - $d[jam] WIB</li>
  <li class='comment'>Komentar: <a href='#'>$baca pembaca</a></li>
  
  <div class='marginsharing'>
  <div class='addthis_toolbox addthis_default_style '>
  <a class='addthis_button_preferred_1'></a>
  <a class='addthis_button_preferred_2'></a>
  <a class='addthis_button_preferred_3'></a>
  <a class='addthis_button_preferred_4'></a>
  <a class='addthis_button_compact'></a>
  <a class='addthis_counter addthis_bubble_style'></a>
  </div> </div> 
  <script type='text/javascript' src='http://s7.addthis.com/js/250/addthis_widget.js#pubid=ra-504c13fd103cdd62'></script> 
  </ul>";
						

  if ($d[gambar]!=''){
						
  echo "
  <img src='img_blog/$d[gambar]' alt='$d[judul]'  width='350' class='imagedetailblog' />
  <p class='ket_gambar'>$d[keterangan_gambar]</p> 
  <p>$d[isi_blog]</p>
  </div>";}

  //NEXT-PREV blog ///////////////////////////////////////////////////////////////////////
  $qp = mysql_query("select id_blog, judul, judul_seo from
  blog where id_blog < '".$val->validasi($_GET['id'],'sql')."' order by id_blog desc limit 1");
  $jp = mysql_num_rows($qp);
  $tp = mysql_fetch_array($qp);
  
  $qn = mysql_query("select id_blog, judul, judul_seo from
  blog where id_blog > '".$val->validasi($_GET['id'],'sql')."' order by id_blog asc limit 1");
  $jn = mysql_num_rows($qn);
  $tn = mysql_fetch_array($qn);
  
  echo "
  <table  width='100%' cellpadding='0' cellspacing='0'>
  <tr class='alt'>
  
  <td align='left' valign='top' width='50%'>";
  if($jp <> 0) {
  echo "<h5><a href='blog-$tp[id_blog]-$tp[judul_seo].html'><span class='panah'>&#9668;</span> $tp[judul]</a></h5>";}
  echo "</td>
  
  <td align='right' valign='top' width='50%'  style=\"text-align:right;\">";
  if($jn <> 0) {
  echo "<h5><a href='blog-$tn[id_blog]-$tn[judul_seo].html'>$tn[judul] <span class='panah'>&#9658;</span></a></h5>";}
  echo "</td>
  
  </tr>
  </table><br/>";  
  // AKHIR NEXT-PREV blog ///////////////////////////////////////////////////////////////////////";	 
				
					
  mysql_query("UPDATE blog SET dibaca=$d[dibaca]+1 
  WHERE id_blog='".$val->validasi($_GET['id'],'sql')."'");       
  
  $komentar = mysql_query("select count(komentar.id_komentar) as jml from komentar 
  WHERE id_blog='".$val->validasi($_GET['id'],'sql')."' AND aktif='Y'");
  $k = mysql_fetch_array($komentar); 
					
  echo "
  <div class='feedback-wrap'>
  <h3>Komentar: $k[jml] &mdash; <span>$d[judul]</span></h3><br>";
			
						
  $p      = new HalKomentarBlog;
  $batas  = 4;
  $posisi = $p->cariPosisi($batas);

  $sql = mysql_query("SELECT * FROM komentar 
  WHERE id_blog='".$val->validasi($_GET['id'],'sql')."' AND aktif='Y' LIMIT $posisi,$batas");
  $jml = mysql_num_rows($sql);
  
  if ($jml > 0){
  while ($s = mysql_fetch_array($sql)){
  $tanggal = tgl_indo($s[tgl]);
  
  $grav_url = 'http://www.gravatar.com/avatar/' . md5( strtolower( trim( $s[url] ) ) ) . '?s=' . urlencode( $default ) . '&s=' .  
  $size;;
  	
  if ($s[url]!=''){    
  
               
  echo " <div class='dvision'>
  <div class='feedback'>
  <img src='$grav_url' width='60' alt='$s[nama_komentar]' >
  <div>
  <h4><a name=$s[id_komentar] id=$s[id_komentar]><a href='http://$s[url]' target='_blank'>$s[nama_komentar]</a></h4>
  <span>$tanggal - $s[jam_komentar] WIB</span>
  <p>";}
  
  else{	
  echo " <div class='dvision'>
  <div class='feedback'>
  <img src='$grav_url' width='60' alt='$s[nama_komentar]' >
  <div>
  <h4><a name=$s[id_komentar] id=$s[id_komentar]><a href='http://$s[url]' target='_blank'>$s[nama_komentar]</a></h4>
  <span>$tanggal - $s[jam_komentar] WIB</span>
  <p>";}
  
  $isian=nl2br($s[isi_komentar]); 
  $isikan=sensor($isian); 
  echo autolink($isikan);								
  
  echo "</p></div></div></div>";}							
		
  $jmldata     = mysql_num_rows(mysql_query("SELECT * FROM komentar 
  WHERE id_blog='".$val->validasi($_GET['id'],'sql')."' AND aktif='Y'"));
  $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
  $linkHalaman = $p->navHalaman($_GET['halkomentar'], $jmlhalaman);
							
  echo "
  <ul id='pagination'>$linkHalaman</ul></div>";}
							
		   
					
  echo " 
  <div class='commentf'>
  <h3>Isi Komentar</h3>
  <form id='commentform' action=simpankomentar.php method='POST' onSubmit=\"return validasi(this)\">
  <input type=hidden name=id value=$_GET[id]>
  
  <fieldset>
  <label>Nama</label>
  <input required type='text' name='nama_komentar' id='name' size='30' value='' class='input' />
  <br style='clear:both' />
								
  <label>Email</label>
  <input type='text' name='url' id='mail' size='30' value='' class='input' />
  <br style='clear:both' />
  
  <textarea cols='25' rows='5' name='isi_komentar' id='message' class='textarea'>Pesan</textarea>
  
  <input required type='text' name='kode' id='code' size='6' maxlength='6' class='input'  style=' width:75px;'/>
  <div class='margincaptcha2a'><img id='captcha' src='terasconfig/captcha.php' border='0' ><a href='JavaScript: captcha();'>
  <div class='margincaptcha3a'><img border='0' alt='' src='terasconfig/refresh.png' align='top'></div></a></div>
  
  <br style='clear:both' />
  <input type='submit' name='submit' class='button'  value='Kirim Komentar'/>
  </fieldset>
  </form>
  </div>
  </section>";
  ?>	
  <!--========= AKHIR DETAIL BLOG ========================-->  
			
			
			
					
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
			