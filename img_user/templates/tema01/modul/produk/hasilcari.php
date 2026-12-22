  
  <div class="content-wrap">
  <div class='container-2'>
  <section class='content'>
					
  <!--========= HASIL PENCARIAN ========================-->
  <?php
  echo "   
  <div class='ctrl'>
  <h2>Hasil Pencarian</h2>";	
  
  $kata = trim($_POST['kata']);
  $kata = htmlentities(htmlspecialchars($kata), ENT_QUOTES);
  $pisah_kata = explode(" ",$kata);
  $jml_katakan = (integer)count($pisah_kata);
  $jml_kata = $jml_katakan-1;
  $cari = "SELECT * FROM produk WHERE " ;
  for ($i=0; $i<=$jml_kata; $i++){
  $cari .= "deskripsi LIKE '%$pisah_kata[$i]%' OR nama_produk LIKE '%$pisah_kata[$i]%'";
  if ($i < $jml_kata ){
  $cari .= " OR "; }}
  
  $cari .= " ORDER BY id_produk DESC LIMIT 5";
  $hasil  = mysql_query($cari);
  $ketemu = mysql_num_rows($hasil);

  if ($ketemu > 0){
					
					
  echo "
  <span class style=\"font-size:14px;font-weight:bold; float:right;\">
  Ditemukan $ketemu produk dengan kata <font style='background-color:#000;color:#fff;'>$kata</font>
  </span>	
  </div><ul id='products' class='list clearfix'>";
  include "$f[folder]/modul/harga/diskon_stok.php";
  while($r=mysql_fetch_array($hasil)){
  $harga = number_format($r[harga],0,",",".");
        	
  if ($r['gambar']!=''){
					
  echo "			
  <li class='da-thumbs'>
  <div class='product-thumb-hover'>
  <section class='left'>
  <img src='img_produk/small_$r[gambar]' alt='$r[nama_produk]' width='200'>";}
										
  $isi_produk = htmlentities(strip_tags($r['deskripsi'])); 
  $isi = substr($isi_produk,0,350); 
  $isi = substr($isi_produk,0,strrpos($isi," ")); 
										
										
  echo "
  <article class='da-animate da-slideFromRight' style='display: block;'>
  <h3>$r[nama_produk]</h3>
  <p><a href=produk-$r[id_produk]-$r[produk_seo].html class='link tip' title='Lihat Detail'></a>&nbsp;
  <a src='img_produk/$r[gambar]' rel='prettyPhoto[gallery1]' class='zoom tip' title='Zoom' ></a></p>
  </article>
  </section>
  </div>
  
  <section class='center'>
  <h3><a href=produk-$r[id_produk]-$r[produk_seo].html> $r[nama_produk]</a></h3>
  <p class='tekscari'>$isi</p>
  </section>
								
  <section class='right'>
  <span class='price'>Rp. $harga,-</span>
  <ul class='menu-button'>
  <li><a href='img_produk/$r[gambar]' rel='prettyPhoto[gallery1]' class='zoom tip' title='Zoom'></a></li>
  <li><a href=produk-$r[id_produk]-$r[produk_seo].html class='link tip' title='Lihat Detail'></a></li>
  </ul>
  </section>			   
  </li>";}}

  else{
  echo " </ul>
  <br/><h3>Tidak ditemukan produk dengan kata <font style='background-color:#000;color:#fff;'>$kata</font></h3>";}
  ?>							
  </section>
  <!--========= AKHIR PENCARIAN ========================-->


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
					
					
  </div>
  </div>
			