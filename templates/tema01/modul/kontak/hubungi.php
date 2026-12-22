  
  
  <div class="content-wrap">
			   
  <div class="container-2">
  <section class="content">
  <h3>Peta Lokasi</h3>
   
  <?php 
  $pet=mysql_fetch_array(mysql_query("SELECT * FROM peta"));	
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  echo "
<script src='https://maps.googleapis.com/maps/api/js?v=3.exp'></script><div style='overflow:hidden;height:$pet[height]px;width:$pet[width];'><div id='gmap_canvas' style='height:$pet[height]px;width:$pet[width];'></div><style>#gmap_canvas img{max-width:none!important;background:none!important}</style></div> <a href='http://www.maps-generator.com'>&nbsp;</a> <script type='text/javascript' src='http://embedmaps.com/google-maps-authorization/script.js?id=40dcf4abacd568f638b282117396bef1a0f4e1fb'></script><script type='text/javascript'>function init_map(){var myOptions = {zoom:17,center:new google.maps.LatLng($pet[longtitude],$pet[latitude]),mapTypeId: google.maps.MapTypeId.ROADMAP};map = new google.maps.Map(document.getElementById('gmap_canvas'), myOptions);marker = new google.maps.Marker({map: map,position: new google.maps.LatLng($pet[longtitude],$pet[latitude])});infowindow = new google.maps.InfoWindow({content:'<strong>$iden[nama_website]</strong><br>$iden[alamat]<br>'});google.maps.event.addListener(marker, 'click', function(){infowindow.open(map,marker);});infowindow.open(map,marker);}google.maps.event.addDomListener(window, 'load', init_map);</script>";?>  		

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
 <?php include "$f[folder]/twit.php";?>				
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
  <h4>Berlangganan Newsletter</h4>
  </div>
		
		
					
  <!--========= NEWSLETTER  ================================-->	  
  <div class="subs">
 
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
			