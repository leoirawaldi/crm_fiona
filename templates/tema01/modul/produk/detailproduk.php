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
<div class="content-wrap">


  <div class="container-2">
    <div style="clear:both; display:block; height:40px"></div>

    <!--================= DETAIL PRODUK ========================-->
    <div class="prod">
      <?php
      $detail = mysql_query("SELECT * FROM produk,kategori,users    
  WHERE kategori.id_kategori=produk.id_kategori AND id_produk='" . $val->validasi($_GET['id'], 'sql') . "'");

      $r = mysql_fetch_array($detail);
      $tgl = tgl_indo($r[tgl_masuk]);
      $baca = $r[dibaca] + 1;
      $beli = $r[dibeli] + 1;

      mysql_query("UPDATE produk SET dibaca='$baca' where id_produk='" . $val->validasi($_GET['id'], 'sql') . "'");
      mysql_query("UPDATE produk SET dibeli='$beli' where id_produk='" . $val->validasi($_GET['id'], 'sql') . "'");


      include "$f[folder]/modul/harga/diskon_stok2.php";

      $iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));

      if ($d[gambar] != '') {


        echo "		
  <div class='clearfix'> 
  <img src='img_produk/$r[gambar]' style='border: 4px solid #e5e5e5;'> 
  </div>";

        echo " <div class='clearfix' >
  <ul id='thumblist' class='clearfix' >";

        $p      = new GaleriProduk;
        $batas  = 4;
        $posisi = $p->cariPosisi($batas);

        $col = 4;

        $g = mysql_query("SELECT * FROM gallery WHERE id_produk='" . $val->validasi($_GET['id'], 'sql') . "'  
  ORDER BY id_gallery DESC LIMIT $posisi,$batas");
        $ada = mysql_num_rows($g);

        if ($ada > 0) {

          $cnt = 0;
          while ($w = mysql_fetch_array($g)) {
            if ($cnt >= $col) {

              $cnt = 0;
            }
            $cnt++;


            echo " 
  <li>  
  <ul>
  <a href='img_galeri/$w[gbr_gallery]' rel='prettyPhoto' 
  title='Harga: <span class style=\"color:#DD430E;font-size:18px;\">Rp. $hargadisc'>  
  <img src='img_galeri/kecil_$w[gbr_gallery]' style=\"border:2px solid #f1f1f1;\" width='45' height='65'
  alt='$r[nama_produk]' /></a>
  </ul></li>";
          }
        } else {
          echo "<center><span class style=\"color:#ccc;font-size:11px;padding-top:20px;\">Gambar lain tidak tersedia.</span></center";
        }

        echo " </ul>
  </div>
  </div>";
      }


      echo "	
  <div class='prod-detail'>
  <h2>$r[nama_produk]
  <div class=\"basic\" data=\"" . $r[rating] . "_" . $r[id_produk] . "\"></div>
  </h2>
  $divharga
  <p class='stok'>Stok: $r[stok]</p><br/>
  <div class='fb-like'  data-href='$iden[url]/produk-$r[id_produk]-$r[produk_seo].html' data-send='false' 
  data-width='auto' data-show-faces='false' data-colorscheme='light' data-layout='button_count'>
  </div>
					
  <div id='tab'>
  <ul class='nav'>
  <li class='nav-one'><a href='#details' class='current'>Deskripsi</a></li>

								
  <div class='marginshare'> 
  <div class='addthis_toolbox addthis_default_style '>
  <a class='addthis_button_preferred_1'></a>
  <a class='addthis_button_preferred_2'></a>
  <a class='addthis_button_preferred_3'></a>
  <a class='addthis_button_preferred_4'></a>
  <a class='addthis_button_compact'></a>
  <a class='addthis_counter addthis_bubble_style'></a>
  </div> 
  </div>
  <script type='text/javascript' src='http://s7.addthis.com/js/250/addthis_widget.js#pubid=ra-504c13fd103cdd62'></script>
  </ul>
							
  <div class='list-wrap'>
  
  <div id='details'>
  <p>$r[deskripsi]</p>
  </div>
			
  <div id='specs' class='hide'>
  <div style='overflow:hidden;min-height:150px;'>
  <div class='fb-comments' data-href='$iden[url]/produk-$r[id_produk]-$r[produk_seo].html' data-num-posts='20' data-width='100%'>
  </div>	  

  </div>
  </div>
      
  </div>
  </div>
  $tombol
  </div>";

      //NEXT-PREV produk ///////////////////////////////////////////////////////////////////////
      $qp = mysql_query("select id_produk, nama_produk, produk_seo from
  produk where id_produk < '" . $val->validasi($_GET['id'], 'sql') . "' order by id_produk desc limit 1");
      $jp = mysql_num_rows($qp);
      $tp = mysql_fetch_array($qp);

      $qn = mysql_query("select id_produk, nama_produk, produk_seo from
  produk where id_produk > '" . $val->validasi($_GET['id'], 'sql') . "' order by id_produk asc limit 1");
      $jn = mysql_num_rows($qn);
      $tn = mysql_fetch_array($qn);

      echo "<div class='post-navigation'> ";

      if ($jp <> 0) {
        echo "<div class='post-previous'><a href='produk-$tp[id_produk]-$tp[produk_seo].html' rel='prev'>
  <span>sebelumnya:</span> $tp[nama_produk]</a></div>";
      }

      if ($jn <> 0) {
        echo "<div class='post-next'><a href='produk-$tn[id_produk]-$tn[produk_seo].html' rel='next'>
  <span>selanjutnya:</span> $tn[nama_produk]</a></div>";
      }

      echo "
  </div>
  <br />";
      // AKHIR NEXT-PREV produk ///////////////////////////////////////////////////////////////////////
      ?>
      <!--================= AKHIR DETAIL PRODUK ========================-->
      <h4>Ulasan Produk</h4>
      <div id="works-container">
        <div class='block-fluid'>
          <div class='row-form'>
            <?php
            $sql2 = mysql_query("select od.*, k.nama_lengkap from orders_detail od
            left join produk p on p.id_produk = od.id_produk
            left join orders o on o.id_orders = od.id_orders
            left join kustomer k on k.id_kustomer = o.id_kustomer
            where  od.id_produk='$r[id_produk]' and od.ulasan !=''");
            if (mysql_num_rows($sql2) < 1) {
              echo "<div class='alert alert-warning'>Tidak ada ulasan yang diberikan oleh pelanggan</div>";
            } else {
              echo "
    <table cellpadding='0' cellspacing='0' width='100%' class='table'>
    <tbody>";
              $no = 0;
              $Rating = 0;

              while ($s = mysql_fetch_array($sql2)) {
                $Rating = $s['rate'];
                ++$no;
                echo "
  <tr>
  
  <td width=50 style=vertical-align:middle>
  <a class='fancybox'><strong>$s[nama_lengkap]</strong></a></tr>
  <tr>
  <td>
                                                      <div id='rate-$no'>
                                                          <input type='hidden'>
                                                          <ul class='ul-star'>";

                for ($i = 1; $i <= 5; $i++) {
                  if ($i <= $Rating) {
                    $selected = 'selected';
                  } else {
                    $selected = '';
                  }
                  echo "
                                                                  <li class='li-star $selected')'>&#9733;</li>";
                }
                echo " 
                                                          </ul>
                                                      </div>
  <div class='fancybox'>$s[ulasan]</div>
  <hr size=3>
  </td>
  </tr>";
              }
              echo "
    </tbody>
    </table>";
            } ?>
          </div>
        </div>
      </div>

      <!--================= REKOMENDASI PRODUK ========================-->
      <h4>Rekomendasi Produk</h4>
      <div id="works-container">

        <?php
        $sql = mysql_query("SELECT * FROM kategori, produk  
  WHERE kategori.id_kategori=produk.id_kategori 
  AND produk.id_kategori=$r[id_kategori]
  ORDER BY rand() LIMIT 4");

        while ($r = mysql_fetch_array($sql)) {
          include "$f[folder]/modul/harga/diskon_stok3.php";
          $harga = number_format($r[harga], 0, ",", ".");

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
  
  </div>";
        }
        ?>
      </div>
    </div>
    <!--================= AKHIR REKOMENDASI PRODUK ========================-->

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
        <div class="fb-container">
          <div class="fb-like-box" data-width="300" data-height="300" data-href="<?php include "terasconfig/fb.php"; ?>" data-border-color="white" data-show-faces="true" data-colorscheme="light" data-stream="false" data-header="false">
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