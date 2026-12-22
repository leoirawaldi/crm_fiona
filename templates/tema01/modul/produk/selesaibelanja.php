 <div class="content-wrap">
   <div class="container-2">
     <section class='content'>

       <!--========= SELESAI BELANJA =====================================================================-->
       <?php
        function getProvinces()
        {
          $curl = curl_init();

          curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.rajaongkir.com/starter/province",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
              "key: 34f143966ee3988d1b7242eacc7a6b8a"
            ),
          ));

          $response = curl_exec($curl);
          $err = curl_error($curl);

          curl_close($curl);

          if ($err) {
            echo "cURL Error #:" . $err;
          } else {
            $response =  json_decode($response, true);
            return $response['rajaongkir']['results'];
          }
        }

        echo "
  <div class='box box-common'>";
        $sid = session_id();
        $sql = mysql_query("SELECT COUNT(*) AS jmlh FROM orders_temp WHERE id_session = '$sid'");
        $r = mysql_fetch_array($sql);

        if ($r[jmlh] < 1) {
          echo "<script>alert('Pilih produk terlebih dahulu untuk dipesan.')</script>";
          echo "<script>document.location.href='index.php';</script>";
          // echo "<script>window.location.assign();</script>";
        }



        //KONDISI LOGIN///////////////////////////////////////////////////////////////////////

        else {
          if ($_SESSION['leveluser'] == 'kustomer') {

            // Tampil Form Pengiriman ///////////////////////////////////////////////////////////////////

            $sql = mysql_query("SELECT id_kustomer, nama_lengkap, alamat, kode_pos, propinsi, kota, email, no_telp, poin 
    FROM kustomer WHERE id_kustomer = '$_SESSION[namauser]'");
            $r = mysql_fetch_array($sql);

            // Dapatkan poin pelanggan
            $poinPelanggan = $r['poin'];
            // Asumsikan konversi poin ke nilai uang jika 1 poin = Rp1
            $nilaiPoin = $poinPelanggan;

            // Mencari berat belanjaan
            $s = "SELECT ot.jumlah, p.* FROM orders_temp ot INNER JOIN produk p ON p.id_produk = ot.id_produk
    WHERE ot.id_session='" . $sid . "'";
            $kuery = mysql_query($s) or die($s);
            $total_berat = 0;
            $total_bayar = 0;
            $subtotal = 0;
            $total = 0; // Initialize total to 0

            while ($d = mysql_fetch_array($kuery)) {

              // Rumus untuk menghitung subtotal dan total    
              $disc = ($d['diskon'] / 100) * $d['harga'];
              $hargadisc = number_format(($d['harga'] - $disc), 0, ",", ".");
              $subtotal = ($d['harga'] - $disc) * $d['jumlah'];
              $total_bayar += $subtotal;
              $total += $subtotal; // Add subtotal to total
              $subtotal_rp = number_format($subtotal, 0, ",", ".");
              $total_rp = number_format($total, 0, ",", ".");
              $harga = number_format($d['harga'], 0, ",", ".");

              $subtotalberat = $d['berat'] * $d['jumlah']; // Total berat per item produk 
              $totalberat = $totalberat + $subtotalberat; // Grand total berat all produk yang dibeli
              $total_berat += $subtotalberat;
            }

            $total_bayar_rp = number_format($total_bayar, 0, ",", ".");

            echo "
    <h4>Data Akun Anda sebagai berikut:</h4>
    <table style='font-size:14px;line-height:25px;'>
    <tr><td width='120px'>Username Anda</b> </td><td>: <b>{$r['id_kustomer']}</b> </td></tr>
    <tr><td>Nama Anda</td><td>: <b>{$r['nama_lengkap']}</b>  </td></tr>
    <tr><td>Alamat Anda</td><td>: <b>{$r['alamat']}</b>  </td></tr>
    <tr><td>Kode Pos</td><td>: <b>{$r['kode_pos']}</b> </td></tr>
    <tr><td>Email</td><td>: <b>{$r['email']}</b> </td></tr>
    <tr><td>No Tlp/HP</td><td>: <b>{$r['no_telp']}</b> </td></tr>
    <tr><td>Poin</td><td>: <b>{$r['poin']}</b> </td></tr>
    </table><br/>

    <div style='clear:both; display:block; height:20px'></div>
    <div class='container-2'>
    <div style='clear:both; display:block; height:20px'></div>
    
    <h4>Alamat Tujuan Pengiriman:</h4>"; ?>

           <form action="aksi.php?act=simpantransaksi" method="POST">
             <table width="100%">
               <tr>
                 <th>Provinsi</th>
                 <td>
                   <input type="hidden" name="berat" id="berat" value="<?= $total_berat; ?>">
                   <input type="hidden" name="total_bayar" id="total_bayar" value="<?= $total_bayar; ?>">
                   <input type="hidden" name="provinsi" id="provinsi" value="">
                   <select name="paymentSelectProvinces" id="paymentSelectProvinces" class="form-control" required>
                     <option></option>
                     <?php foreach (getProvinces() as $p): ?>
                       <option value="<?= $p['province_id']; ?>"><?= $p['province']; ?></option>
                     <?php endforeach; ?>
                   </select>
                 </td>
               </tr>
               <tr>
                 <th>Kabupaten/Kota</th>
                 <td>
                   <input type="hidden" name="kabupaten" id="kabupaten" value="">
                   <select name="paymentSelectRegencies" id="paymentSelectRegencies" class="form-control" required>
                     <option>-Pilih Kabupaten/Kota</option>
                   </select>
                 </td>
               </tr>
               <tr>
                 <th>Kurir</th>
                 <td>
                   <div class="form-group" id="groupPaymentSelectKurir">
                     <select name="paymentSelectKurir" id="paymentSelectKurir" class="form-control" required>
                       <option>-Pilih Kurir-</option>
                     </select>
                   </div>
                 </td>
               </tr>
               <tr>
                 <th>Total Belanja</th>
                 <td>
                   <p>Rp <?= $total_bayar_rp; ?></p>
                 </td>
               </tr>
               <tr>
                 <th>Gunakan Poin</th>
                 <td>
                   <input type="checkbox" name="use_poin" id="use_poin" value="<?= $nilaiPoin; ?>"> Gunakan poin (<?= $nilaiPoin; ?>)
                 </td>
               </tr>
               <tr>
                 <th>Biaya Pengiriman</th>
                 <td>
                   <p id="paymentSendingPrice">Rp 0</p>
                   <input type="hidden" name="total" id="biaya_total" value="<?= $total_bayar; ?>" />
                   <input type="hidden" name="biaya" id="biaya" value="<?= $total_bayar; ?>" readonly />
                 </td>
               </tr>
               <tr> 
                 <th>Total Pembayaran</th>
                 <td>
                   <p id="paymentTotalAll">Rp <?= $total_bayar_rp; ?></p>
                   <input type="hidden" name="total_bayar_final" id="total_bayar_final" value="<?= $total_bayar; ?>">
                 </td>
               </tr>
             </table>
             <br />



           <?php
            echo "

  
  <div class='catatan'><span class='panah'>&#9658;</span> 
  Barang yang dipesan akan dikirim sesuai alamat yang tertera diatas, 
  <br/>setelah anda melakukan konfirmasi pembayaran.</div>
  
  
  <br/>
  <blink> 
  <input type=submit class='tombol' value='SELESAIKAN BELANJA ANDA'>
  </blink>
  </form>
  
  
  </section>";
          }


          //KONDISI BELUM LOGIN/////////////////////////////////////////////////////////

          else {

            echo "
  <h4>Bila anda telah terdaftar sebagai member kami, silahkan login dibawah ini:</h4>
  <form method=post action='member/cek_login.php?lf=selesaibelanja' class='form-register'>
						
  <div class='registerbox'>
  <fieldset>
  
  <div class='control-group'>
  <label  class='control-label'>Username:</label>
  <div class='controls'>
  <input required type='text'  name='username' class='input-xlarge'>
  </div>
  </div>
  	
  <div class='control-group'>
  <label  class='control-label'>Password:</label>
  <div class='controls'>
  <input required type='password' name='password'  class='input-xlarge'>
  </div>
  </div>
	
  
  <div class='pull-right'>
  <input type='Submit' class='submit' value='LOGIN'>
  <br/>
  <br/><p><a href='lupa-password.html'>Lupa password?</a></p>
  
    
  </div>
  </form>
  

  <div style='clear:both; display:block; height:20px'></div>
  <div class='container-2'>
  <div style='clear:both; display:block; height:20px'></div>";



            echo "<h4>Bila anda ingin menjadi member kami, silahkan <a href='daftar.html'>daftar</a> di bawah ini:</h4>
  <form method=post action='aksi.php?act=daftarkustomer&lf=selesaibelanja' class='form-register'>
  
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

  
  <div class='control-group'>"; ?>
             <label class='control-label'><span class='red'>*</span> Propinsi:</label>
             <input type="hidden" name="propinsi" id="provinsi" value="">
             <select name="provinsi" id="paymentSelectProvinces" class="form-control" required>
               <option>-Pilih Provinsi-</option>
               <?php foreach (getProvinces() as $p): ?>
                 <option value="<?= $p['province_id']; ?>"><?= $p['province']; ?></option>
               <?php endforeach; ?>
             </select>
             <?php
              // <div class='controls'>
              // <input required type='text'  name='propinsi' class='input-xlarge'>
              echo "
  </div>
  </div>
  
  
  <div class='control-group'>
  <label for='select01' class='control-label'>
  <span class='red'>*</span>Kota:</label>
  <div class='controls'>"; ?>
             <input type="hidden" name="kota" id="kabupaten" value="">
             <select name="paymentSelectRegencies" id="paymentSelectRegencies" class="form-control" required>
               <option>-Pilih Kabupaten/Kota</option>
             </select>
         <?php


            // <select name='kota'>
            // <option value='' selected>- Pilih Kota -</option>";
            // $tampil=mysql_query("SELECT * FROM kota ORDER BY nama_kota");
            // while($r=mysql_fetch_array($tampil)){
            // echo "<option value=$r[nama_kota]>$r[nama_kota]</option>";}
            // echo"<option value='lainnya'>- Lainnya -</option></select>
            echo "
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
  <a href='javascript:history.go(-1)'><input type='button' value='Kembali' class='submit'/></a>
  <input type='Submit' class='submit' value='Daftar'>
  </div>
  </form>
  </section>";
          }
        }

          ?>
         <!--========= AKHIR SELESAI BELANJA ================================================-->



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