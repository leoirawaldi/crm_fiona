  
  
  
  
  <!--========= DAFTAR MEMBER ========================-->  
  
  <div class="content-wrap">
  <div class="container-2">
		
  <?php
  echo"
				
  <section class='content'>
  <h2>Pendaftaran Member &nbsp;<small>|&nbsp;&nbsp;silahkan isi formulir dengan lengkap dan benar.</small></h2>
  <form method=post action=aksi.php?act=daftarkustomer&lf=daftar class='form-register'>
						
  <h3>Akun Anda</h3>
  <div class='registerbox'>
  <fieldset>
  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Username:</label>
  <div class='controls'>
  <input required type='text'  name='username' class='input-xlarge'>
  </div>
  </div>
							
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Password:</label>
  <div class='controls'>
  <input required type='password' name='password'  class='input-xlarge'>
  </div>
  </div>
		
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Ulangi Password:</label>
  <div class='controls'>
  <input required type='password' name='password2'  class='input-xlarge'>
  </div>
  </div>
		
							
  </fieldset>
  </div>						
						
						
  <h3>Informasi Data & Alamat Anda</h3>
  <div class='registerbox'>
  <fieldset>
  
  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Nama Lengkap:</label>
  <div class='controls'>
  <input required type='text'  name='nama_lengkap' class='input-xlarge'>
  </div>
  </div>
  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Email:</label>
  <div class='controls'>
  <input required type='text'  name='email' class='input-xlarge'>
  </div>
  </div>
  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Alamat Lengkap:</label>
  <div class='controls'>
  <textarea required name='alamat' class='input-xlarge'></textarea>
  </div>
  </div>
  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Kode Pos:</label>
  <div class='controls'>
  <input required type='text'  name='kode_pos' class='input-xlarge'>
  </div>
  </div>

  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> Propinsi:</label>
  <div class='controls'>
  <input required type='text'  name='propinsi' class='input-xlarge'>
  </div>
  </div>
  
  
  <div class='control-group'>
  <label for='select01' class='control-label'>
  <span class='red'>*</span>Kota:</label>
  <div class='controls'>
  <select name='kota'>
  <option value='' selected>- Pilih Kota -</option>";
  $tampil=mysql_query("SELECT * FROM kota ORDER BY nama_kota");
  while($r=mysql_fetch_array($tampil)){
  echo "<option value=$r[nama_kota]>$r[nama_kota]</option>";}
  echo"<option value='lainnya'>- Lainnya -</option></select>
  </div>
  </div>  
  
  
  <div class='control-group'>
  <label  class='control-label'>Kota Lainnya:</label>
  <div class='controls'>
  <input type='text' name='kotalain' class='input-xlarge'>
  </div>
  </div>
  
  <div class='control-group'>
  <label  class='control-label'><span class='red'>*</span> No Telepon/HP:</label>
  <div class='controls'>
  <input required type='text' name='no_telp' class='input-xlarge'>
  </div>
  </div>
  
  </fieldset>
  </div>
						
						
  <div class='pull-right'>
  <input type='Submit' class='submit' value='Daftar'>
  </div>
  </form>
  </section>";
  
  ?>
  <!--========= AKHIR DAFTAR MEMBER ========================-->  
										
					
					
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
			