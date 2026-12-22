  <!--========= DAFTAR MEMBER ========================-->

  <div class="content-wrap">
    <div class="container-2">

      <?php
      echo "
				
  <section class='content'>
  <h2>Login Member &nbsp;<small>|&nbsp;&nbsp;silahkan isi Username dan Password Anda dengan benar.</small></h2>
  <form method=post action='member/cek_login.php?lf=selesaibelanja' class='form-register'>
						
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
  
  <br/>
  <br/><p><a href='lupa-password.html'>Lupa password?</a></p>  
  
  </div>
  </div>
		
		
  </fieldset>
  </div>						
						
				
						
  <div class='pull-right'>
  <input type='Submit' class='submit' value='Login'>
  </div>
  </form>
  </section>";

      ?>
      <!--========= AKHIR DAFTAR MEMBER ========================-->



      <!--========= SIDEBAR ========================-->
      <?php include "$f[folder]/modul/sidebar/sidebar.php"; ?>
      <!--========= AKHIR SIDEBAR =================-->




      <div class="container-2">
        <div style="clear:both; display:block; height:40px"></div>


        <!--========= PERTANYAAN ================================-->
        <div class="one-third first">
          <h4>Ada Pertanyaan?</h4>
          <?php
          $iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
          echo "
  <span class='footer_time'>Hari Kerja: $iden[hari_kerja]<br/>Jam: $iden[jam_kerja]</span> 
  <span class='footer_address'>$iden[alamat]</span>
  <span class='footer_phone'>$iden[no_telp]</span> 
  <span class='footer_mail'>$iden[email]</span>";
          ?>
        </div>
        <!--========= AKHIR PERTANYAAN ================================-->


        <!--========= TWITTER  ================================-->
        <?php include "$f[folder]/twit.php"; ?>
        <!--========= AKHIR TWITTER  ================================-->





        <!--========= FACEBOOK  ================================-->
        <div class="one-third">
          <h4><?php include "terasconfig/nama_web.php"; ?> on Facebook</h4>
          <div class="fb-container ">
            <div class="fb-like-box"
              data-width="320" data-height="300"
              data-href="<?php include "terasconfig/fb.php"; ?>"
              data-border-color="white" data-show-faces="true"
              data-colorscheme="light"
              data-stream="false" data-header="false">
            </div>
          </div>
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
          if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = htmlspecialchars($_POST['email']);
            $mail = explode("@", $email);
            $akun = $mail[1];
            $cek = mysql_num_rows(mysql_query("SELECT * FROM newsletter WHERE email='$email'"));
            $array = array("yahoo.com", "ymail.com", "yahoo.co.id", "rocketmail.com", "gmail.com");

            if ($cek > 0) {
              echo "<fieldset><h5 class='subscribes'>Email sudah terdaftar sebelumnya.
  <a href='javascript:history.go(-1);'><input type='button' value='ulangi' class='submit'></a></h5></fieldset>";
            } elseif (!in_array($akun, $array)) {
              echo "<fieldset><h5 class='subscribes'>Maaf email yang anda inputkan tidak valid.
  <a href='javascript:history.go(-1);'><input type='button' value='ulangi' class='submit'></a></h5></fieldset>";
            } else {
              mysql_query("INSERT INTO newsletter SET email='$email'");
              echo "<p class style=\"text-align:center;font-size:14px\">Terima kasih telah berlangganan produk kami.</p>";
            }
          } else {
            echo "
  <form method='post' action='' class='subscribes'>
  <fieldset>
  <input type='text' name='email'  class='subscribe' value='masukan email anda' onBlur='if (this.value == ''){this.value = 'masukan  email anda'; }' onFocus='if (this.value== 'masukan email anda') {this.value = ''; }' />
  <input type='submit' name='submit' value='Daftar' class='submit' />
  </fieldset>
  </form>";
          }
          ?>
        </div>
        <!--========= AKHIR NEWSLETTER  ================================-->


      </div>
    </div>