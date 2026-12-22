					
  <aside class="sidebar">
  
  
  <!--========= KATEGORI BLOG ================================-->	 
  <div class="side">
  <h4>Kategori Blog</h4>
  <ul class="cat">
  <?php               
  $kategoriblog=mysql_query("select nama_kategoriblog, kategoriblog.id_kategoriblog, kategoriblog_seo,  
                         count(blog.id_kategoriblog) as jml 
                         from kategoriblog left join blog 
                         on blog.id_kategoriblog=kategoriblog.id_kategoriblog 
                         group by nama_kategoriblog
						 order by rand() ");
						 
   while($k=mysql_fetch_array($kategoriblog)){
   echo "
   <li>
   <a href='kategoriblog-$k[id_kategoriblog]-$k[kategoriblog_seo].html'>$k[nama_kategoriblog] 
   <span class='jumprod'>($k[jml])</span></a>
   </li>";}
   ?>
   </ul>
   </div>
  <!--========= AKHIR KATEGORI BLOG ==============================-->	 

  
  
  
  <!--========= BANK PEMBAYARAN ================================-->	  
  <div class="side">
  <h4>Bank Pembayaran</h4>
  <?php
  $bank=mysql_query("SELECT * FROM mod_bank ORDER BY nama_bank ASC");
  while($b=mysql_fetch_array($bank)){
  echo "<div class='boxbank'>
  <div class='bank'><img src='img_bank/$b[gambar]' border='0' width='50' class='imgbank'></div>
  <div class='bank'>Bank $b[nama_bank] No. Rek : $b[no_rekening]
  an. $b[pemilik]</div></div>";}?>
  </div>
  <!--========= AKHIR BANK PEMBAYARAN================================-->	  
  
  
  <!--========= PRODUK TERLARIS ================================-->	  
  <div class="side">
  <h4>Produk Bestsellers</h4>
  <?php 
  $best=mysql_query("SELECT * FROM produk ORDER BY dibeli DESC LIMIT 3");
  while($r=mysql_fetch_array($best)){
  $harga     =  number_format(($r[harga]),0,",",".");
  $disc      = ($r[diskon]/100)*$r[harga];
  $hargadisc = number_format(($r[harga]-$disc),0,",",".");
  $d=$r['diskon'];

  echo "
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
  </div>";}
  ?>
  </div>
  <!--========= AKHIR PRODUK TERLARIS ================================-->	  
			
							
  <!--========= ARTIKEL ================================-->	  
  <div class="side">
  <h4>Artikel</h4>
  <?php 
  $terkini=mysql_query("SELECT * FROM blog WHERE headline='Y' ORDER BY id_blog DESC LIMIT 2");
  while($t=mysql_fetch_array($terkini)){
  $tgl = tgl_indo($t['tanggal']);
  
  echo "
  <div class='entry'>
  <div class='da-thumbs'>
  <div>
  <img src='img_blog/small_$t[gambar]' alt=''>
  <article class='da-animate da-slideFromRight' style='display: block;'>
  <p><a href=blog-$t[id_blog]-$t[judul_seo].html class='link'></a></p>
  </article>
  </div>
  </div>
  <h3><a href=blog-$t[id_blog]-$t[judul_seo].html>$t[judul]</a></h3>
  <span><a href=blog-$t[id_blog]-$t[judul_seo].html>$tgl</a></span>
  </div>";}
  ?>
  </div>
  <!--========= AKHIR ARTIKEL  ================================-->	  
						
	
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
  
  
  
  <!--========= IKLAN ================================-->	 
  <div class="side">
  <?php
  $iklan=mysql_query("SELECT * FROM iklan WHERE aktif='Ya' ORDER BY rand() DESC LIMIT 1");

  while($b=mysql_fetch_array($iklan)){
  echo " 
  <a href='$b[url]' 'target='_blank' title='$b[judul]'><img src='img_iklan/$b[gambar]' width='250' border='0'></a><br/><br/>";}
  ?>   	 					
  </div>  
  <!--========= AKHIR IKLAN ================================-->	 
  
  
   
   
   
  </aside>
					
  </div>