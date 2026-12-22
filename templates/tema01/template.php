  <?php
    error_reporting(0);
    $theme = mysql_fetch_array(mysql_query("SELECT * FROM templates"));
    $iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
    ?>
  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
  <html xmlns="http://www.w3.org/1999/xhtml">

  <HEAD>

      <!--========= Facebook ========================-->
      <div id="fb-root"></div>
      <script>
          (function(d, s, id) {
              var js, fjs = d.getElementsByTagName(s)[0];
              if (d.getElementById(id)) return;
              js = d.createElement(s);
              js.id = id;
              js.src = "//connect.facebook.net/id_ID/all.js#xfbml=1";
              fjs.parentNode.insertBefore(js, fjs);
          }(document, 'script', 'facebook-jssdk'));
      </script>
      <!--========= Akhir Facebook ========================-->

      <title><?php include "terasconfig/teraskreasi_titel.php"; ?></title>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta name="robots" content="index, follow">
      <meta name="description" content="<?php include "terasconfig/teraskreasi_meta1.php"; ?>">
      <meta name="keywords" content="<?php include "terasconfig/teraskreasi_meta2.php"; ?>">
      <meta http-equiv="Copyright" content="Cici Busana" "cicibusana@gmail.com">
      <meta name="author" content="Cici Busana" "#">
      <meta http-equiv="imagetoolbar" content="no">
      <meta name="language" content="Betawi-Indonesia">
      <meta name="revisit-after" content="7">
      <meta name="webcrawlers" content="all">
      <meta name="rating" content="general">
      <meta name="spiders" content="all">

      <!--=========FAVICON ========================-->
      <link rel="shortcut icon" href="<?php echo "$iden[favicon]" ?>" />
      <link rel="alternate" type="application/rss+xml" title="RSS 2.0" href="terasconfig/rss.xml" />

      <!--========= CSS ========================-->
      <link rel="stylesheet" media="screen" href="<?php echo "$f[folder]/css/$theme[pembuat].css" ?>" type="text/css" />
      <link rel="stylesheet" media="screen" href="<?php echo "$f[folder]/css/prettyPhoto.css" ?>" type="text/css" />
      <link rel="stylesheet" media="screen" href="<?php echo "$f[folder]/css/tipsy.css" ?>" type="text/css" />
      <link rel="stylesheet" media="screen" href="<?php echo "$f[folder]/css/camera.css" ?>" type="text/css" />


      <!--========= JS =========================================================================================-->
      <script src="<?php echo "$f[folder]/js/jquery-1.8.2.min.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/css3-mediaqueries.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/modernizr-1.7.min.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.prettyPhoto.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.tipsy.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.easing.1.3.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/camera.min.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.jcarousel.min.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery-hover-effect.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.hoverIntent.minified.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.dcmegamenu.1.3.3.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.tweet.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/jquery.quovolver.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/organictabs.jquery.js" ?>" type="text/javascript"></script>
      <script src="<?php echo "$f[folder]/js/custom.js" ?>" type="text/javascript"></script>

      <script type="text/javascript">
          function captcha() {
              var c_currentTime = new Date();
              var c_miliseconds = c_currentTime.getTime();

              document.getElementById('captcha').src = 'terasconfig/captcha.php?x=' + c_miliseconds;
          }
      </script>


      <script type="text/javascript">
          $(document).ready(function($) {
              $('#mega-menu-3').dcMegaMenu({
                  rowItems: '2',
                  speed: 'fast',
                  effect: 'fade'
              });
          });
      </script>

      <script type="text/javascript">
          $(function() {
              $("#tab").organicTabs({
                  "speed": 200
              });
          });
      </script>



      <script type="text/javascript">
          jQuery(document).ready(function() {
              jQuery("a[rel^='prettyPhoto']").prettyPhoto({
                  animationSpeed: 'slow',
                  theme: 'facebook',
                  slideshow: 3000
              });
              jQuery('.ts-display-pf-img').hover(
                  function() {
                      jQuery(this).find('.rollover').stop().fadeTo(500, 0.43);
                  },
                  function() {
                      jQuery(this).find('.rollover').stop().fadeTo(500, 0);
                  }
              )
          });
      </script>

      <link rel="stylesheet" href="plugin/jRating/jRating.jquery.css" type="text/css" />
      <script type="text/javascript" src="plugin/jRating/jRating.jquery.js"></script>
      <script type="text/javascript">
          $(document).ready(function() {
              $('.basic').jRating();
          });
      </script>


      <!--========= OPEN GRAPH FACEBOOK  =====================================================-->
      <meta property="og:title" content="<?php include "terasconfig/teraskreasi_titel.php"; ?>" />
      <meta property="og:type" content="blog" />
      <meta property="og:image" content="<?php include "terasconfig/img_produk.php"; ?>" />
      <meta property="og:url" content="<?php include "terasconfig/url_produk.php"; ?>" />
      <meta property="og:site_name" content="<?php include "terasconfig/nama_web.php"; ?>" />
      <meta property="og:image:width" content="500" />
      <meta property="og:image:height" content="500" />
      <!--========= AKHIR OPEN GRAPH FACEBOOK  =====================================================-->


      <!--========= TWITTER CARD =====================================================-->
      <meta name="twitter:card" content="summary">
      <meta name="twitter:site" content="<?php echo "$iden[user_twitter]" ?>">
      <meta name="twitter:title" content="<?php include "terasconfig/teraskreasi_titel.php"; ?>">
      <meta name="twitter:description" content="<?php include "terasconfig/teraskreasi1.php"; ?>">
      <meta name="twitter:creator" content="<?php echo "$iden[user_twitter]" ?>">
      <meta name="twitter:image" content="<?php include "terasconfig/img_produk.php"; ?>" />
      <meta name="twitter:domain" content="<?php echo "$iden[url]" ?>">
      <meta name="twitter:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?>" />
      <!--========= AKHIR TWITTER CARD =====================================================-->


      <!--=========  GOOGLE PLUS META =====================================================-->
      <meta itemprop="name" content="<?php include "terasconfig/teraskreasi_titel.php"; ?>" />
      <meta itemprop="description" content="<?php include "terasconfig/teraskreasi1.php"; ?>" />
      <meta itemprop="image" content="<?php include "terasconfig/img_produk.php"; ?>" />
      <!--========= AKHIR GOOGLE PLUS META =====================================================-->



      <style>
          /* Notification Container */
          .notif-container {
              position: relative;
              display: inline-block;
          }

          /* Notification Button */
          #notif-link {
              color: #fff;
              text-decoration: none;
              font-size: 16px;
              position: relative;
          }

          /* Notification Count */
          .notif-count {
              background: #e74c3c;
              color: #fff;
              border-radius: 50%;
              padding: 0 6px;
              position: absolute;
              top: -8px;
              right: -8px;
              font-size: 12px;
          }

          /* Notification Panel */
          .notif-panel {
              display: none;
              position: absolute;
              background: #333;
              color: #fff;
              border-radius: 5px;
              box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
              width: 250px;
              top: 100%;
              right: 0;
              z-index: 1000;
              max-height: 300px;
              overflow-y: auto;
          }

          /* Notification Header */
          .notif-header {
              display: flex;
              justify-content: space-between;
              padding: 10px;
              background: #444;
              border-bottom: 1px solid #555;
          }

          /* Close Button */
          .notif-close {
              background: none;
              border: none;
              color: #fff;
              font-size: 18px;
              cursor: pointer;
          }

          /* Notification List */
          .notif-list {
              list-style: none;
              padding: 0;
              margin: 0;
          }

          .notif-item {
              padding: 10px;
              border-bottom: 1px solid #555;
          }

          .notif-item:last-child {
              border-bottom: none;
          }

          /* Notification Link */
          .notif-link {
              color: #fff;
              text-decoration: none;
          }

          .notif-link:hover {
              text-decoration: underline;
          }
      </style>
  </head>

  <!--========= BACKGROUND================================-->
  <?php
    $r = mysql_fetch_array(mysql_query("SELECT * FROM background"));
    echo "<body style='background: url($r[gambar]) white top center no-repeat fixed;'>";
    ?>
  <!--========= AKHIR BACKGROUND================================-->


  <div id="page_wrap">
      <header>


          <!--========= NOTIFASI LOGIN ========================-->
          <?php
            if (($_SESSION[namauser] != '') and ($_SESSION[leveluser] == 'kustomer')) {
                $sql = mysql_query("SELECT * FROM kustomer WHERE id_kustomer='$_SESSION[namauser]'");
                $r = mysql_fetch_array($sql);

                $sql2 = mysql_query("SELECT * FROM orders WHERE id_kustomer='$_SESSION[namauser]' 
  AND status_order='Baru' ORDER BY id_orders DESC LIMIT 2");
                $count = mysql_num_rows($sql);

                echo "<div id='top'>
  <span>";

                echo "<script src='$f[folder]/js/selamat2.js' type='text/javascript'></script>
  <b style='color:#fff;'>$r[nama_lengkap]</b>
  </span><div>  </div>";

                // Notification button and dropdown
                echo "<div class='notif-container'>
            <a id='notif-link' href='#' title='Notifications'>
                <i class='fa fa-bell'></i> 
                <span class='notif-count'>";

            echo "🔔";

                echo "</span></a>
            <!-- Notification Dropdown -->
            <div id='notif-panel' style='display: none;'>
                <ul class='notif-list' style='background:white'>";
                // Fetch the latest promos
                $notif_list_query = mysql_query("SELECT * FROM promo ORDER BY id_promo DESC LIMIT 5");
                while ($notif_row = mysql_fetch_array($notif_list_query)
                ) {
                    $gambar = $notif_row['gambar'] ? "<img src='img_promo/small_{$notif_row['gambar']}' width='50' style='margin-right: 10px;' />" : "<img src='../img_promo/default.png' width='50' style='margin-right: 10px;' />";
                    $tanggal = date('d M Y', strtotime($notif_row['tanggal_promo']));

                    echo "<li class='notif-item' style='display: flex; align-items: center; padding: 10px; border-bottom: 1px solid #ddd;'>
        <a href='#' class='notif-link' title='{$notif_row['judul_promo']}' style='display: flex; align-items: center; text-decoration: none; color: #333;'>
            {$gambar}
            <div>
                <strong>{$notif_row['judul_promo']}</strong><br>
                <span style='color: #888;'>{$tanggal}</span>
            </div>
        </a>
    </li>";
                }

                echo "</ul>
            </div>
        </div>";
                echo "</div>";
            } else {
                echo "
  <div id='top'>
  <span>
  <script src='$f[folder]/js/almanak.js' type='text/javascript'></script> | 
  <script src='$f[folder]/js/selamat.js' type='text/javascript'></script>
  </span>
  <div></div>
  </div>";
            }
            ?>
          <!--========= AKHIR NOTIFASI LOGIN ========================-->
          <script>
              document.getElementById('notif-link').addEventListener('click', function(event) {
                  event.preventDefault();
                  var notifPanel = document.getElementById('notif-panel');
                  notifPanel.style.display = notifPanel.style.display === 'none' ? 'block' : 'none';
              });
          </script>
          <div id="top2">

              <!--=========  NOTIFASI LOGIN 2 ========================-->
              <ul class="myaccountmenu">
                  <?php
                    if (isset($_SESSION['namauser']) && $_SESSION['leveluser'] == 'kustomer') {
                        // Ambil data pelanggan
                        $sql = mysql_query("SELECT * FROM kustomer WHERE id_kustomer='$_SESSION[namauser]'");
                        $r = mysql_fetch_array($sql);

                        // Ambil data order
                        $sql2 = mysql_query("SELECT * FROM orders WHERE id_kustomer='$_SESSION[namauser]' 
    AND status_order='Baru' ORDER BY id_orders DESC LIMIT 2");
                        $count = mysql_num_rows($sql2);

                        if ($count > 0) {
                            // Tampilkan link dan poin
                            echo "
        <li>
        <a href='member/media.php?module=profil'>Akun Anda</a>
        <a href='lihat-order.html'>Lihat Order</a>
        <a href='logout.php'>Logout</a>
        <a href='#'>Poin saya : Rp. " . number_format($r['poin'], 0, ',', '.') . "</a>
        </li>";
                        }
                    } else {
                        echo "<li></li>";
                    }
                    ?>

              </ul>
              <!--========= AKHIR NOTIFASI LOGIN 2 ========================-->



              <!--========= LOGIN BOX ========================-->
              <div id="login-box" class="login-popup">
                  <a href="#" class="close"><img src=<?php echo "$f[folder]/images/process-stop.png" ?>
                          class="btn_close" title="tutup" alt="Tutup" /></a>
                  <form method=post action='member/cek_login.php?lf=daftarnlogin' class="signin">
                      <fieldset class="textbox">
                          <label class="username">
                              <span>Username</span>
                              <input id="username" name="username" value="" type="text" autocomplete="on" placeholder="Username">
                          </label>
                          <label class="password">
                              <span>Password</span>
                              <input id="password" name="password" value="" type="password" placeholder="Password">
                          </label>
                          <input class="submit" type=submit value='Login' style='height:25px; width:60px;background: #000;
  color:#fff;font-family:teraskreasi;cursor:pointer;font-weight:bold;margin-bottom:5px;' />
                          <p>
                              <a class="forgot" href='lupa-password.html'>Lupa password?</a> / <a class="register" href="daftar.html">Daftar</a>
                          </p>
                      </fieldset>
                  </form>
              </div>
              <!--========= AKHIR LOGIN BOX ========================-->

              <!--========= KERANJANG BELANJA========================-->
              <div id="demo-header">
                  <?php require_once "terasconfig/item.php"; ?>
              </div>
          </div>
  </div>
  <!--========= AKHIR KERANJANG BELANJA========================-->


  <div id="top3">

      <!--========= LOGO WEBSITE ========================-->
      <div class="logo"> <?php
                            $logo = mysql_query("SELECT * FROM logo ORDER BY id_logo DESC LIMIT 1");
                            while ($b = mysql_fetch_array($logo)) {
                                $iden = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
                                echo "<a href='$iden[url]'><img src='img_logo/$b[gambar]'/></a>";
                            }
                            ?></div>
      <!--========= AKHIR LOGO WEBSITE ========================-->

      <!--========= SEARCH ========================-->
      <form action="hasil-pencarian.html" method="post" class="search_bar">
          <fieldset>
              <input type="text" name="kata" class="search" placeholder="pencarian" />
              <input type="submit" name="submit" class="submit" />
          </fieldset>
      </form>
  </div>
  <!--========= AKHIR SEARCH ========================-->

  </header>

  <div id="container">

      <!--========= MENU PRODUK ========================-->
      <nav>
          <ul id='mega-menu-3' class='mega-menu'>
              <?php
                function get_menu($data, $urutan = 0)
                {
                    static $i = 1;
                    $tab = str_repeat(" ", $i);
                    if ($data[$urutan]) {
                        $html = "$tab<li>";
                        $i++;
                        foreach ($data[$urutan] as $v) {
                            $child = get_menu($data, $v->id_menu);
                            $html .= "$tab<li class='first'>";
                            $html .= '<a class="' . $css . '" href="' . $v->link . '">' . $v->nama_menu . '</a>';
                            if ($child) {
                                $i--;
                                $html .= "<ul>$child";
                                $html .= "$tab</ul>";
                            }
                            $html .= '</li>';
                        }
                        $html .= "$tab</li>";
                        return $html;
                    } else {
                        return false;
                    }
                }

                $result = mysql_query("SELECT * FROM menu WHERE aktif='Ya' ORDER BY urutan");
                while ($row = mysql_fetch_object($result)) {
                    $data[$row->id_parent][] = $row;
                }
                $menu = get_menu($data);
                echo "$menu";
                ?>
              <li class='first'><a href="#login-box" class="last login-window">Login</a></li>
              <li class='first'><a href="daftar.html">Daftar</a></li>
          </ul>
      </nav>
      <!--========= AKHIR MENU PRODUK ========================-->



      <!--========= KONTEN ========================-->
      <?php include "konten.php"; ?>
      <!--========= AKHIR KONTEN =================-->

      <footer>
          <div class="content-wrap">


              <!--=========  SHARE ========================-->
              <ul class="social">

                  <?php
                    $teraskreasi = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
                    echo "				
  <li><a href='http://www.facebook.com/share.php?u=$teraskreasi[url]' class='tip' title='Facebook' target='_blank'>";
                    ?><img src=<?php echo "$f[folder]/images/social-icon-facebook.png" ?> width="16" height="16" /></a></li>

                  <?php
                    $teraskreasi = mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
                    echo "				
  <li><a href='http://twitter.com/home?status=$teraskreasi[url]' class='tip' title='Twitter' target='_blank'>";
                    ?><img src=<?php echo "$f[folder]/images/social-icon-twitter.png" ?> width="16" height="16" /></a></li>

                  <li><a href="rss.xml" target="_blank" class="tip" title="RSS">
                          <img src=<?php echo "$f[folder]/images/social-icon-rss.png" ?>
                              alt="RSS" width="16" height="16" /></a></li>

              </ul>
              <!--========= AKHIR SHARE ========================-->


              <!--========= BANK ========================-->
              <ul class="payment">
                  <?php include "hits.php"; ?> </ul>
              <!--========= AKHIR BANK ========================-->



              <!--========= COPYRIGHT ========================-->
              <p style="font-size:12px;">Copyright &copy; <?= date("Y") ?> <a href="<?php include "terasconfig/url_web.php"; ?>">
                      <?php include "terasconfig/nama_web.php"; ?>.</a></p>
              <!--========= AKHIR  COPYRIGHT ========================-->

          </div>

      </footer>
  </div>
  </div>

  <!--========= KE ATAS ========================-->
  <div id="back-top">
      <a href="#top">
          <article><img src=<?php echo "$f[folder]/images/balikatas.png" ?> width="20" height="20" title="ke atas" />
          </article>
      </a>
  </div>
  <!--========= AKHIR KE ATAS ========================-->



  <script src="<?php echo "$f[folder]/js3/jsliderelatedpages.js" ?>" type="text/javascript"></script>

  <script type="text/javascript">
      $().ready(function() {
          $('#jsrp_related').jsliderelatedposts({
              speed: 1000,
              scrolltrigger: 0.50,
              smartwidth: true
          });
      });
  </script>






  <script type="text/javascript">
      function mycarousel_initCallback(carousel) {
          // Disable autoscrolling if the user clicks the prev or next button.
          carousel.buttonNext.bind('click', function() {
              carousel.startAuto(0);
          });
          carousel.buttonPrev.bind('click', function() {
              carousel.startAuto(0);
          });
          // Pause autoscrolling if the user moves with the cursor over the clip.
          carousel.clip.hover(function() {
              carousel.stopAuto();
          }, function() {
              carousel.startAuto();
          });
      };
      jQuery(document).ready(function() {
          jQuery('#mycarousel, #mycarouselnew').jcarousel({
              auto: 0,
              wrap: 'last',
              initCallback: mycarousel_initCallback
          });
      });
  </script>

  <script type="text/javascript">
      jQuery(function($) {
          $(".tweet").tweet({
              join_text: "auto",
              username: "<?php include "terasconfig/tw.php"; ?>",
              avatar_size: 30,
              count: 12,
              auto_join_text_default: " we said, ",
              auto_join_text_ed: " we ",
              auto_join_text_ing: " we were ",
              auto_join_text_reply: " we replied ",
              auto_join_text_url: " we were checking out ",
              loading_text: "loading tweets..."
          });
      });
  </script>

  </body>

  </html>


  <script>
      function tick() {
          $('#ticker_01 li:first').slideUp(function() {
              $(this).appendTo($('#ticker_01')).slideDown();
          });
      }
      setInterval(function() {
          tick()
      }, 5000);


      function tick2() {
          $('#ticker_02 li:first').slideUp(function() {
              $(this).appendTo($('#ticker_02')).slideDown();
          });
      }
      setInterval(function() {
          tick2()
      }, 5000);


      function tick3() {
          $('#ticker_03 li:first').animate({
              'opacity': 0
          }, 200, function() {
              $(this).appendTo($('#ticker_03')).css('opacity', 3);
          });
      }
      setInterval(function() {
          tick3()
      }, 4000);

      function tick4() {
          $('#ticker_04 li:first').slideUp(function() {
              $(this).appendTo($('#ticker_04')).slideDown();
          });
      }

      $.ajax({
          url: 'http://search.twitter.com/search.json',
          data: 'q=%23javascript',
          dataType: 'jsonp',
          timeout: 10000,
          success: function(data) {
              if (!data.results) {
                  return false;
              }

              for (var i in data.results) {
                  var result = data.results[i];
                  var $res = $("<li />");
                  $res.append('<img src="' + result.profile_image_url + '" />');
                  $res.append(result.text);

                  console.log(data.results[i]);
                  $res.appendTo($('#ticker_04'));
              }
              setInterval(function() {
                  tick4()
              }, 4000);

              $('#example_4').show();
          }
      });

      // $("#paymentSelectProvinces").select2({
      //                   placeholder: 'Pilih Provinsi',
      //           language: 'id'
      //       })

      //       $("#paymentSelectRegencies").select2({
      //           placeholder: 'Pilih Kabupaten/Kota',
      //           language: 'id'
      //       })

      //       $("#paymentSelectProvinces").select2({
      //           placeholder: 'Pilih Provinsi',
      //           language: 'id'
      //       })

      //       $("#paymentSelectRegencies").select2({
      //           placeholder: 'Pilih Kabupaten/Kota',
      //           language: 'id'
      //       })

      $("#paymentSelectProvinces").change(function() {


          // $("#paymentSelectRegencies").select2({
          //     placeholder: 'Loading..',
          //     language: 'id'
          // })
          // $("#paymentSelectRegenciesOngkir").select2({
          //     placeholder: 'Loading..',
          //     language: 'id'
          // })
          const id = $(this).val();
          console.log(id)
          $.ajax({
              url: "rajaongkir.php?q=kab",
              type: "post",
              dataType: "json",
              async: true,
              data: {
                  id: id
              },
              success: function(data) {
                  // $("#paymentSelectRegencies").select2({
                  //     placeholder: 'Pilih Kabupaten/Kota',
                  //     language: 'id'
                  // })
                  $("#paymentSelectRegencies").html(data);
                  // $("#paymentSelectRegenciesOngkir").select2({
                  //     placeholder: 'Pilih Kabupaten/Kota',
                  //     language: 'id'
                  // })
                  $("#paymentSelectRegenciesOngkir").html(data);
                  $("#paymentTextErrorAboveSelectKurir").hide();
                  getNamaProv(id);

              }
          });
      });

      function getNamaProv(id) {
          $.ajax({
              url: "rajaongkir.php?q=namaprov",
              type: "post",
              dataType: "json",
              async: true,
              data: {
                  id: id
              },
              success: function(data) {
                  $("#provinsi").val(data['province']);
              }
          });
      }

      $("#paymentSelectProvincesOngkir").change(function() {
          // $("#paymentSelectRegenciesOngkir").select2({
          //     placeholder: 'Loading..',
          //     language: 'id'
          // })
          const id = $(this).val();
          $.ajax({
              url: "rajaongkir.php?q=kab",
              type: "post",
              dataType: "json",
              async: true,
              data: {
                  id: id
              },
              success: function(data) {
                  // $("#paymentSelectRegenciesOngkir").select2({
                  //     placeholder: 'Pilih Kabupaten/Kota',
                  //     language: 'id'
                  // })
                  $("#paymentSelectRegenciesOngkir").html(data);
                  $("#paymentTextErrorAboveSelectKurir").hide();
              }
          });
      })

      $("#paymentSelectRegenciesOngkir").change(paymentOngkirPrice)

      function paymentOngkirPrice() {
          $("#paymentSendingPriceOngkir").text("Loading..")
          const id = $("#paymentSelectRegenciesOngkir").val();
          const berat = $("#berat").val();
          $.ajax({
              url: "",
              type: "post",
              dataType: "json",
              async: true,
              data: {
                  id: id,
                  berat: berat
              },
              success: function(data) {
                  let id = data;
                  console.log(id);
                  $("#paymentSendingPriceOngkir").text("Rp " + number_format(id).split(",").join("."));
                  const price = $("#biaya");
                  const total = parseInt(price) + parseInt(id);
                  $("#paymentTotalAll").text("Rp " + number_format(total).split(",").join("."));
                  $("#total_bayar_final").val(total);
              }
          });
      }

      $("#paymentSelectProvinces").change(paymentSelectKurir);

      $("#paymentSelectRegencies").change(paymentSelectKurir);
      $("#paymentSelectRegencies").change(getNamaKab);

      function getNamaKab() {
          id = $("#paymentSelectRegencies").val();
          $.ajax({
              url: "rajaongkir.php?q=namakab",
              type: "post",
              dataType: "json",
              async: true,
              data: {
                  id: id
              },
              success: function(data) {
                  $("#kabupaten").val(data['city_name']);
              }
          });
      }

      function paymentSelectKurir() {
          // $("#paymentSelectKurir").select2({
          //     placeholder: 'Loading..',
          //     language: 'id'
          // })

          const total = $("#biaya").val();
          $("#paymentTotalAll").text("Rp " + total);
          $("#total_bayar_final").val(total);
          $("#paymentSendingPrice").text("Rp 0");
          const destination = $("#paymentSelectRegencies").val();
          const berat = $("#berat").val();
          if (destination === "") {
              $("#paymentTextErrorAboveSelectKurir").show();
          } else {
              $("#paymentTextErrorAboveSelectKurir").hide();
              $.ajax({
                  url: "rajaongkir.php?q=kurir",
                  type: "post",
                  dataType: "json",
                  async: true,
                  data: {
                      destination: destination,
                      berat: berat
                  },
                  success: function(data) {
                      // $("#paymentSelectKurir").select2({
                      //     placeholder: 'Pilih Salah Satu',
                      //     language: 'id'
                      // })
                      $("#paymentSelectKurir").html(data);
                  }
              });
          }
      }

      $("#paymentSelectKurir").change(paymentSelectService);

      // Variabel global untuk menyimpan nilai total
      let totalBayar = 0;

      function paymentSelectService() {
          let id = $("#paymentSelectKurir").val();
          id = id.split('-');
          id = id[0];
          if (id === "") {
              id = 0;
          }
          $("#paymentSendingPrice").text("Rp " + number_format(id).split(",").join("."));
          $("#ongkir").val(id);
          const price = $("#biaya").val();
          totalBayar = parseInt(price) + parseInt(id); // Update variabel global
          $("#paymentTotalAll").text("Rp " + number_format(totalBayar).split(",").join("."));
          $("#total_bayar_final").val(totalBayar);
      }

      document.addEventListener('DOMContentLoaded', function() {
          const checkbox = document.getElementById('use_poin');
          const totalBayarElem = document.getElementById('paymentTotalAll');
          const totalBayarInput = document.getElementById('total_bayar_final');
          const nilaiPoin = parseInt(checkbox.value);

          checkbox.addEventListener('change', function() {
              let updatedTotalBayar = totalBayar; // Gunakan nilai dari variabel global

              if (checkbox.checked) {
                  updatedTotalBayar -= nilaiPoin;
                  if (updatedTotalBayar < 0) {
                      updatedTotalBayar = 0;
                  }
              }

              totalBayarElem.innerText = `Rp ${updatedTotalBayar.toLocaleString('id-ID')}`;
              totalBayarInput.value = updatedTotalBayar;
          });

          // Update nilai total pada saat awal
          const initialTotalBayar = parseInt(totalBayarInput.value);
          totalBayarElem.innerText = `Rp ${initialTotalBayar.toLocaleString('id-ID')}`;
      });


      function number_format(number, decimals, decPoint, thousandsSep) {
          number = (number + '').replace(/[^0-9+\-Ee.]/g, '')
          var n = !isFinite(+number) ? 0 : +number
          var prec = !isFinite(+decimals) ? 0 : Math.abs(decimals)
          var sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep
          var dec = (typeof decPoint === 'undefined') ? '.' : decPoint
          var s = ''

          var toFixedFix = function(n, prec) {
              var k = Math.pow(10, prec)
              return '' + (Math.round(n * k) / k)
                  .toFixed(prec)
          }

          // @todo: for IE parseFloat(0.55).toFixed(0) = 0;
          s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.')
          if (s[0].length > 3) {
              s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep)
          }
          if ((s[1] || '').length < prec) {
              s[1] = s[1] || ''
              s[1] += new Array(prec - s[1].length + 1).join('0')
          }

          return s.join(dec)
      }
  </script>
  <script src="<?php echo "$f[folder]/js/active.js" ?>" type="text/javascript"></script>

  <!--========= Copyright © 2020 IM Parfum =======================-->