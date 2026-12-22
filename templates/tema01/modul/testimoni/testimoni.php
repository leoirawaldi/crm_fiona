<style>
  .ul-star {
    margin: 0;
    padding: 0;
  }

  .li-star-off {
    list-style-type: none;
    display: inline-block;
    color: #F0F0F0;
    text-shadow: 0 0 1px #666666;
    font-size: 23px;
  }

  .li-star {
    cursor: pointer;
    list-style-type: none;
    display: inline-block;
    color: #F0F0F0;
    text-shadow: 0 0 1px #666666;
    font-size: 23px;
  }

  .highlight-star,
  .selected {
    color: #F4B30A;
  }

  .ul-star {
    margin: 0;
    padding: 0;
  }

  .li-star-off {
    list-style-type: none;
    display: inline-block;
    color: #F0F0F0;
    text-shadow: 0 0 1px #666666;
    font-size: 23px;
  }

  .li-star {
    cursor: pointer;
    list-style-type: none;
    display: inline-block;
    color: #F0F0F0;
    text-shadow: 0 0 1px #666666;
    font-size: 23px;
  }

  .highlight-star,
  .selected {
    color: #F4B30A;
  }
</style>

<script>
  function highlightStar(obj, id) {
    removeHighlight(id);
    $('#rate-' + id + ' li').each(function(index) {
      $(this).addClass('highlight-star');
      if (index == $('#rate-' + id + ' li').index(obj)) {
        return false;
      }
    });
  }

  // event yang terjadi pada saat kita mengarahkan kursor kita ke sebuah object
  function removeHighlight(id) {
    $('#rate-' + id + ' li').removeClass('selected');
    $('#rate-' + id + ' li').removeClass('highlight-star');
  }

  function addRating(obj, id) {
    $('#rate-' + id + ' li').each(function(index) {
      $(this).addClass('selected');
      $('#rate-' + id + ' #rating').val((index + 1));
      if (index == $('#rate-' + id + ' li').index(obj)) {
        return false;
      }
    });
  }

  function resetRating(id) {
    if ($('#rate-' + id + ' #rating').val() != 0) {
      $('#rate-' + id + ' li').each(function(index) {
        $(this).addClass('selected');
        if ((index + 1) == $('#rate-' + id + ' #rating').val()) {
          return false;
        }
      });
    }
  }
</script>
<div class="content-wrap">

  <div class="container-2">
    <section class="content">



      <div class="feedback-wrap">


        <?php
        $testi1 = mysql_query("select count(testimoni.id_testimoni) as jml from testimoni WHERE dibaca='Y'");
        $k = mysql_fetch_array($testi1);
        echo "
  <h3>$k[jml] Testimoni Pelanggan</h3><br>";

        $p      = new HalTestimoni;
        $batas  = 8;
        $posisi = $p->cariPosisi($batas);

        $testi = mysql_query("SELECT *  FROM testimoni WHERE dibaca='Y' ORDER BY id_testimoni DESC  LIMIT $posisi,$batas");
        while ($t = mysql_fetch_array($testi)) {
          $tgl = tgl_indo($t[tanggal]);
          $grav_url = 'http://www.gravatar.com/avatar/' . md5(strtolower(trim($t[email]))) . '?d=' . urlencode($default) . '&s=' .
            $size;;

          echo " <div class='dvision'>
  <div class='feedback'>
  <img src='$grav_url' width='60' alt='$t[nama]'>
  <div>
  <h4>$t[nama]</h4>
  <span>$t[kota] - $tgl</span>
  <p>$t[pesan]</p></div></div></div>";
        }

        $jmldata     = mysql_num_rows(mysql_query("SELECT * FROM testimoni WHERE dibaca='Y'"));
        $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
        $linkHalaman = $p->navHalaman($_GET['haltestimoni'], $jmlhalaman);

        echo "
  <ul id='pagination'>$linkHalaman</ul></div>";

        ?>


        <h3>Tulis Testimoni</h3>

        <form action='testimoni-aksi.html' method='post' class="contactForm" id="ajax-contact-form">
          <p><input required type="text" name='nama' value="Nama">
            &nbsp;
            <input required type="text" name='email' value="Email">
            &nbsp;
            <input required type="text" name='kota' value="Asal/Kota">
          </p>


          <p><textarea required name='pesan' rows="10" cols="20" onBlur="if (this.value == ''){this.value = 'Pesan'; }" onFocus="if 
  (this.value == 'Pesan') {this.value = '';}">Pesan</textarea></p>

          <p>
          <div id='rate-1'>
            <input type='hidden' name='rating' id='rating' value=''>
            <ul class='ul-star' onMouseOut='resetRating(1)'>
              <?php
              $Rating = 0;
              for ($i = 1; $i <= 5; $i++) {
                if ($i <= $Rating) {
                  $selected = 'selected';
                } else {
                  $selected = '';
                }
                echo "<li class='li-star $selected' onmouseover='highlightStar(this, 1)' onmouseout='removeHighlight(1)' onClick='addRating(this,1)'>&#9733;</li>";
              }
              ?>
            </ul>
          </div>
          </p>
          <br>
          <br>

          <input required type='text' name='kode' id='code' size='6' maxlength='6' class='text-input' />
          <div class='margincaptcha2'><img id='captcha' src='terasconfig/captcha.php' border='0'><a href='JavaScript: captcha();'>
              <div class='margincaptcha3'><img border='0' alt='' src='terasconfig/refresh.png' align='top'></div>
            </a></div>

          <br />
          <p><input type="submit" name="submit" class="submit" value="Kirim Testimoni"></p>
        </form>

    </section>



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
          <div class="fb-like-box" data-width="320" data-height="300" data-href="<?php include "terasconfig/fb.php"; ?>" data-border-color="white" data-show-faces="true" data-colorscheme="light" data-stream="false" data-header="false">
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