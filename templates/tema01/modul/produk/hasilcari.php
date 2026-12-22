  
  <div class="content-wrap">
  <div class='container-2'>
  <section class='content'>
					
  <!--========= HASIL PENCARIAN ========================-->
  <?php
  echo "   
  <div class='ctrl'>
  <h2>Hasil Pencarian</h2>";	

  if ((isset($_POST['submit'])) AND ($_POST['kata'] <> "")){ 

  //menerima dan membaca data yang di terima via form metode POST
  $kata = trim($_POST['kata']);
  $kata = htmlentities(htmlspecialchars($kata), ENT_QUOTES);
  $pisah_kata = explode(" ",$kata);
  $jml_katakan = (integer)count($pisah_kata);
  $jml_kata = $jml_katakan-1;
  

  ////////////PRODUK//////////////////////////////////////////////////////////////////////////////////////////
  $cari = "SELECT * FROM produk WHERE " ;
  for ($i=0; $i<=$jml_kata; $i++){
  $cari .= "deskripsi LIKE '%$pisah_kata[$i]%' OR nama_produk LIKE '%$pisah_kata[$i]%'";
  if ($i < $jml_kata ){
  $cari .= " OR "; } }
  
  $cari .= " ORDER BY id_produk DESC LIMIT 20";
  $hasilproduk = mysql_query($cari);
  $ketemu = mysql_num_rows($hasilproduk);
  
  if ($ketemu > 0){
					
  echo "
  <span class style=\"font-size:14px;font-weight:bold; float:right;\">
  Ditemukan $ketemu produk dengan kata <font style='background-color:#000;color:#fff;'>$kata</font>
  </span>	
  </div><ul id='products' class='list clearfix'>";
  
  include "$f[folder]/modul/harga/diskon_stok.php";
  while($r=mysql_fetch_array($hasilproduk)){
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
  
  //////////// BLOG //////////////////////////////////////////////////////////////////////////////////////////
  $cari = "SELECT * FROM blog WHERE " ;
  for ($i=0; $i<=$jml_kata; $i++){
  $cari .= "isi_blog LIKE '%$pisah_kata[$i]%' or judul LIKE '%$pisah_kata[$i]%'";
  if ($i < $jml_kata ){
  $cari .= " OR "; } }
  
  $cari .= " ORDER BY id_blog DESC LIMIT 20";
  $hasilblog  = mysql_query($cari);
  $ketemu = mysql_num_rows($hasilblog);
       
  if ($ketemu > 0){
  echo "
  <span class style=\"font-size:14px;font-weight:bold; float:right;\">
  Ditemukan $ketemu produk dengan kata <font style='background-color:#000;color:#fff;'>$kata</font>
  </span>	
  </div><ul id='products' class='list clearfix'>";
  
  
  while($r=mysql_fetch_array($hasilblog)){
  $tgl = tgl_indo($r[tanggal]);
  $tanggalan=explode(' ', $tgl);
  $baca = $r[dibaca]+1;
  
  mysql_query("UPDATE blog SET dibaca='$baca' where id_blog='".$val->validasi($_GET['id'],'sql')."'");
  
  $komentar = "SELECT * FROM komentar WHERE id_blog= '".$r['id_blog']."'";
  $zalkomentar = mysql_query($komentar);
  $total_komentar = mysql_num_rows($zalkomentar);
	
		
  echo "							
  <div class='entry da-thumbs'>
  <div class='blog-entry'>
  <div class='meta'>
  <span><strong>$tanggalan[0]</strong><small class style=\"font-size:10px;letter-spacing:-1px;margin-bottom:-8px;\">$tanggalan[1]</small>
  <small>$tanggalan[2]</small></span>
  </div>";
  
  if ($r['gambar']!=''){
  echo "<a href='blog-$r[id_blog]-$r[judul_seo].html'>
  <img src='img_blog/small_$r[gambar]' alt='$r[judul]'/></a>
  </div>
  <h2><a href='blog-$r[id_blog]-$r[judul_seo].html'>$r[judul]</a></h2>
  <ul>
  <li class='comment'>Komentar: <a href='#'>$total_komentar</a></li>
  </ul>";}
  
							
  $isi_blog =(strip_tags($r[isi_blog])); 
  $isi = substr($isi_blog,0,280); 
  $isi = substr($isi_blog,0,strrpos($isi," ")); 
 
  echo "	
  <p class='teksmarjin'>$isi..</p>
  <span><a href=blog-$r[id_blog]-$r[judul_seo].html>selengkapnya</a></span>
  </div>";}}				
     
  else{
  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  
  
  
  echo "
  <h4>Data yang Anda cari tidak ada pada database kami.</h4> ";}
  
  }}
  
  else{
  echo "
  <h4>Silahkan masukan kata kunci yang Anda cari.</h4> ";}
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
					
					
  </div>
  </div>
			