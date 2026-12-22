  
  
  <div class="content-wrap">
			   
  <div class="container-2">
  <section class="content">
  <h3>Peta Lokasi</h3>
   
  <?php 
  $pet=mysql_fetch_array(mysql_query("SELECT * FROM peta"));	
  echo "
  <iframe width='$pet[width]' height='$pet[height]' frameborder='0' scrolling='no' marginheight='0' marginwidth='0'  
src='http://maps.google.co.id/maps/ms?msa=0&amp;msid=203381980094640223245.0004aea3b102f7a4b1e3b&amp;ie=UTF8&amp;t=m&amp;vpsrc=1&amp;ll=$pet[longtitude],$pet[latitude]&amp;spn=0,0&amp;output=embed'></iframe>";
  ?>  		

  <br/> 						
  <br/> <br/> 						
  <br/><h3>Form Hubungi Kami</h3>
                     
  <form action='hubungi-aksi.html' method='post' class="contactForm" id="ajax-contact-form" >
  <p><input required type="text" name='nama' value="Nama">
                            &nbsp;
  <input required type="text"  name='email' value="Email" >
                            &nbsp;
  <input required type="text" name='subjek' value="Subjek" >
  </p>
						  
						  
  <p><textarea required name='pesan' rows="10" cols="20" onBlur="if (this.value == ''){this.value = 'Pesan'; }" onFocus="if 
  (this.value == 'Pesan') {this.value = '';}">Pesan</textarea></p>
					
  <input required type='text' name='kode' id='code' size='6' maxlength='6' class='text-input' />
  <div class='margincaptcha2'><img id='captcha' src='terasconfig/captcha.php' border='0' ><a href='JavaScript: captcha();'>
  <div class='margincaptcha3'><img border='0' alt='' src='terasconfig/refresh.png' align='top'></div></a></div>

  <br/>					  
  <p><input type="submit" name="submit" class="submit" value="Kirim Pesan"></p>
  </form>    
						 
  </section>
					
					
					
  <!--========= SIDEBAR ========================-->
  <?php include "$f[folder]/modul/sidebar/sidebar.php";?>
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
			