					
  <aside class="sidebar">
  
  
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

  
  
  <!--========= ARTIKEL ================================-->	  
  <div class="side">
  <h4>Artikel</h4>
  <?php 
  $terkini=mysql_query("SELECT * FROM blog WHERE headline='Y' ORDER BY id_blog DESC LIMIT 4");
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