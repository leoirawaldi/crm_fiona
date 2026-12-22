  <div class="content-wrap">


    <!--=========  TESTIMONI  ========================-->
    <?php
    echo "
  <div class='container-2'>
  <section class='content'>
  <h3>Testimoni</h3>";


    $nama = trim($_POST[nama]);
    $email = trim($_POST[email]);
    $pesan = trim($_POST[pesan]);

    $teraskreasi = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));


    if (empty($nama)) {
      echo "<span class='new-comment-heading'>Anda belum mengisikan NAMA</span>
  <a href=javascript:history.go(-1)><input type='submit' 
  class='contact-form-button' value='Ulangi Lagi' name='submit'/></a>";
    } elseif (empty($email)) {
      echo "<span class='new-comment-heading'>Anda belum mengisikan EMAIL</span>
  <a href=javascript:history.go(-1)><input type='submit' 
  class='contact-form-button' value='Ulangi Lagi' name='submit'/></a>";
    } elseif (empty($pesan)) {
      echo "<span class='new-comment-heading'>Anda belum mengisikan PESAN</span>
  <a href=javascript:history.go(-1)><input type='submit' 
  class='contact-form-button' value='Ulangi Lagi' name='submit'/></a>";
    } else {
      function antiinjection($data)
      {
        $filter_sql = mysql_real_escape_string(stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES))));
        return $filter_sql;
      }

      $nama = antiinjection($_POST['nama']);
      $email = antiinjection($_POST['email']);
      $pesan = antiinjection($_POST['pesan']);

      if (!empty($_POST['kode'])) {
        if ($_POST['kode'] == $_SESSION['captcha_session']) {

          // Mengatasi input komentar tanpa spasi
          $split_text = explode(" ", $pesan);
          $split_count = count($split_text);
          $max = 57;

          for ($i = 0; $i <= $split_count; $i++) {
            if (strlen($split_text[$i]) >= $max) {
              for ($j = 0; $j <= strlen($split_text[$i]); $j++) {
                $char[$j] = substr($split_text[$i], $j, 1);
                if (($j % $max == 0) && ($j != 0)) {
                  $v_text .= $char[$j] . ' ';
                } else {
                  $v_text .= $char[$j];
                }
              }
            } else {
              $v_text .= " " . $split_text[$i] . " ";
            }
          }


          mysql_query("INSERT INTO testimoni(nama,
                                    email,
                                    pesan,
                                    tanggal) 
                        VALUES('$_POST[nama]',
                               '$_POST[email]',
                               '$v_text',
                               '$tgl_sekarang')");

          echo "<br/><br/>
  <h3>Terima Kasih</h3>
  <h4>Atas testimoni anda di $teraskreasi[nama_website], kami segera merespon pesan anda.</h4>";


          $kepada = "$teraskreasi[email]";
          $judul = "Ada Testimoni di $teraskreasi[nama_website]";
          $pesan = "Baru saja ada yang kirim testimoni di $teraskreasi[nama_website]\n";
          $pesan .= "Cek Administrator: $teraskreasi[url]/editweb";
          mail($kepada, $judul, $pesan, "From: $teraskreasi[email]\n Content-type:text/html\r\n");
        } else {
          echo "<br/><br/><h4>Kode yang Anda masukkan tidak cocok !</h4>
  <a href=javascript:history.go(-1) class='contactForm'>
  <input type='submit' class='submit' value='Ulangi Lagi' name='submit'/></a><br/>";
        }
      } else {
        echo "<span class='new-comment-heading'>Anda belum memasukkan kode</span>
  <a href=javascript:history.go(-1)><input type='submit' 
  class='contact-form-button' value='Ulangi Lagi' name='submit'/></a>";
      }
    }

    echo "</section>";

    ?>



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
      <div class="one-third">
        <div class="fb-container ">

          <div style="width:236px;font-size:8px;text-align:right;">
            <script type="text/javascript">
              document.write(unescape("%3Cscript src='http://twitterforweb.com/twitterbox.js?username=<?php include "terasconfig/tw.php"; ?>&settings=1,1,3,236,550,fff,0,ffffff,666666,1,1' type='text/javascript'%3E%3C/script%3E"));
            </script>
          </div>

        </div>
      </div>
      <!--========= AKHIR TWITTER  ================================-->



      <!--========= FACEBOOK  ================================-->
      <div class="one-third">
        <h4><?php include "terasconfig/nama_web.php"; ?> on Facebook</h4>
        <div class="fb-container ">
          <div class="fb-like-box" data-width="320" data-height="300" data-href="<?php include "terasconfig/fb.php"; ?>" data-border-color="white" data-show-faces="true" data-colorscheme="light" data-stream="false" data-header="false">
          </div>
        </div>
      </div>
      <!--========= AKHIR FACEBOOK  ================================-->



    </div>
    <div class="container-2">
      <div style="clear:both; display:block; height:40px"></div>


      <div class="ship">
        <a href="#"><img src=<?php echo "$f[folder]/images/service-1.png" ?> width="48" height="48" /></a>
        <h4>Layanan Pelanggan</h4>
        <?php
        $ym = mysql_query("select * from mod_ym order by id desc");
        while ($t = mysql_fetch_array($ym)) {
          echo "<span>
  <a href='ymsgr:sendIM?$t[username]'>
  <img src='http://opi.yahoo.com/online?u=$t[username]&amp;m=g&amp;t=1' border='0' height='16' width='64'
  class='tip' title='$t[nama]'></a></span>";
        }
        ?>
      </div>



      <!--========= NEWSLETTER  ================================-->
      <div class="subs">
        <h4>Berlangganan Newsletter</h4>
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