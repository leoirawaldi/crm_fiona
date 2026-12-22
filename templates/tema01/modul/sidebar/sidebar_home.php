					
  <aside class="sidebar">
  
  
  <!--========= AKATEGORI PRODUK ================================-->	  
  <div class="side">
  <h4>Kategori Produk</h4>
  <nav id="menu_box">
  <ul class="zalmenu">
  <?php               
  $kategori=mysql_query("select nama_kategori, kategori.id_kategori, kategori_seo,  
                         count(produk.id_kategori) as jml 
                         from kategori left join produk 
                         on produk.id_kategori=kategori.id_kategori 
                         group by nama_kategori");
						 
  while($k=mysql_fetch_array($kategori)){
  $nama_kategori=strtoupper($k[nama_kategori]);
  $id=$k[id_kategori];
   
  echo "
  <li><a class='collapsed'>$nama_kategori
  <span class='jumkat'>&nbsp;($k[jml])</span></a><ul>";

  $sql   = "SELECT * FROM produk WHERE id_kategori=$id ORDER BY id_produk DESC";		
  $hasil = mysql_query($sql);
  while($r=mysql_fetch_array($hasil)){
	
  echo "<li><a href='produk-$r[id_produk]-$r[produk_seo].html' title='$r[judul]'>$r[nama_produk]</a></li>"; }
  echo "</ul></li>";}
  ?>
  </ul>
  </nav>
  </div>
  <!--========= AKHIR KATEGORI PRODUK ================================-->	  

  
  
  
  <!--========= PRODUK TERLARIS ================================-->	  
  <div class="side">
  <h4>Produk Bestsellers</h4>
  <ul id="ticker_02" class="ticker">
  <?php 
  $best=mysql_query("SELECT * FROM produk ORDER BY dibeli DESC LIMIT 10");
  while($r=mysql_fetch_array($best)){
  $harga     =  number_format(($r[harga]),0,",",".");
  $disc      = ($r[diskon]/100)*$r[harga];
  $hargadisc = number_format(($r[harga]-$disc),0,",",".");
  $d=$r['diskon'];

  echo "
  <li>
  <div class='entry'>
  <div class='da-thumbs'>
  <div>
  <img src='img_produk/small_$r[gambar]' alt=''>
  <article class='da-animate da-slideFromRight' style='display: block;'>
  <p><a href='produk-$r[id_produk]-$r[produk_seo].html' class='link'></a></p>
  </article>
  </div>
  </div>
  <h3><a href='produk-$r[id_produk]-$r[produk_seo].html'>$r[nama_produk]</a></h3>
  <small>Rp. $hargadisc</small>
  </div>
  </li>";}
  ?>
  </ul>
  </div>
  <!--========= AKHIR PRODUK TERLARIS ================================-->	  
			

  <!--========= TESTIMONI ================================-->	  
  <div class="side">
  <h4>Testimoni Pelanggan</h4>
  <ul class="fade">		
  <?php
  $testi=mysql_query("SELECT *  FROM testimoni WHERE dibaca='Y' ORDER BY id_testimoni DESC LIMIT 8");
  while($t=mysql_fetch_array($testi)){
  $tgl = tgl_indo($t[tanggal]); 
  $grav_url = 'http://www.gravatar.com/avatar/' . md5( strtolower( trim( $t[email] ) ) ) . '?d=' . urlencode( $default ) . '&s=' .
  $size;;

  if ($t[email]!=''){
  echo " <li class='feed'>";
  echo " <img src='$grav_url' height='15' class='image-align-zal'>";}   

  else{
  echo "";}   

  echo "<p>$t[pesan]</p><br/>
  <small>&mdash; $t[nama] / $t[kota]</small>";
  echo "</li>";}
  ?>				   
  </ul>
  </div>
  <!--========= AKHIR TESTIMONI ================================-->	 
   
  </aside>
					
  </div>