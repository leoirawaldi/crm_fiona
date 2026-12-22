  
  <!--========= HALAMAN ERROR ================================-->	  
  <div class="content-wrap">
  <div class="container-2">
  <div style="clear:both; display:block; height:40px"></div>
  <div class="fourpage">
  <h2><strong><span>!</span>404</strong><span> !</span></h2>
  <h3>Page Not Found Error</h3>
  <p>Maaf halaman yang anda cari tidak dapat ditemukan. Atau telah dihapus.</p>
  </div>
  <div style="clear:both; display:block; height:40px"></div>
  </div>
  <!--========= AKHIR HALAMAN ERROR ================================-->	  
  
  
				
					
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
			