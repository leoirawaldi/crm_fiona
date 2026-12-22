					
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