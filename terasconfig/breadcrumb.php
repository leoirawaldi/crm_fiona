 
  <?php
  
  $beranda = mysql_query("SELECT link FROM menu WHERE id_menu='7'");
  $b       = mysql_fetch_array($beranda);
  
  if($_GET['module']=='home'){
  echo "<li><a href='$b[link]'>Beranda</a></li>";}
  
  elseif($_GET['module']=='profilkami'){
  echo "<a href='$b[link]'>Beranda</a> | Profil Kami";}
	
  elseif($_GET['module']=='carabeli'){
  echo "<a href='$b[link]'>Beranda</a> | Cara Pembelian";}
  
  elseif($_GET['module']=='diskon'){
  echo "<a href='$b[link]'>Beranda</a> | Produk Diskon";}
  
  
  elseif($_GET['module']=='semuaproduk'){
  echo "<a href='$b[link]'>Beranda</a> | Koleksi Produk";}
  

  elseif($_GET['module']=='semuadownload'){
  echo "<a href='$b[link]'>Beranda</a> | Download Katalog";}
  

  elseif($_GET['module']=='testimoniaksi'){
  echo "<a href='$b[link]'>Beranda</a> | Testimoni Pelanggan";}

  elseif($_GET['module']=='testimoni'){
  echo "<a href='$b[link]'>Beranda</a> | Testimoni Pelanggan";}



  elseif($_GET['module']=='keranjangbelanja'){
  echo "<a href='$b[link]'>Beranda</a> | Keranjang Belanja";}
  
  elseif($_GET['module']=='hubungikami'){
  echo "<a href='$b[link]'>Beranda</a> | Hubungi Kami";}
  
  
  elseif($_GET['module']=='hubungiaksi'){
  echo "<a href='$b[link]'>Beranda</a> | Hubungi Kami";}


  elseif($_GET['module']=='hasilcari'){
  echo "<a href='$b[link]'>Beranda</a> | Hasil Pencarian";}

  elseif($_GET['module']=='selesaibelanja'){
  echo "<a href='$b[link]'>Beranda</a> | Data Pembeli";}

  elseif($_GET['module']=='simpantransaksi'){
  echo "<a href='$b[link]'>Beranda</a> | Transaksi Selesai";}


  elseif($_GET['module']=='halamanstatis'){
  $detail=mysql_query("SELECT * FROM halamanstatis,users WHERE judul_seo='$_GET[judul]'");
  $d   = mysql_fetch_array($detail);
  echo "<a href='$b[link]'>Beranda</a> | $d[judul]";}
  
  
  elseif($_GET['module']=='login'){
  echo "<a href='$b[link]'>Beranda</a> | Login Kustomer";}
  

  elseif($_GET['module']=='daftar'){
  echo "<a href='$b[link]'>Beranda</a> | Pendaftaran Kustomer";}

  elseif($_GET['module']=='lupapassword'){
  echo "<a href='$b[link]'>Beranda</a> | Permintaan Password Baru";}

  elseif($_GET['module']=='kirimpassword'){
  echo "<a href='$b[link]'>Beranda</a> | Permintaan Password Baru";}



  //PRODUK ///////////////////////////////////////////////////////////////////////////////////
  elseif($_GET['module']=='detailproduk'){
  $detail	=mysql_query("SELECT * FROM produk,kategori WHERE kategori.id_kategori=produk.id_kategori AND id_produk='$_GET[id]'");
  $d		= mysql_fetch_array($detail);
  
  echo "<a href='$b[link]'>Beranda</a> | 
  <a href=kategori-$d[id_kategori]-$d[kategori_seo].html>$d[nama_kategori]</a> | $d[nama_produk]";}
  
  elseif($_GET['module']=='detailkategori'){
  $detail	=mysql_query("SELECT nama_kategori from kategori where id_kategori='$_GET[id]'");
  $d		= mysql_fetch_array($detail);
  echo "<a href='$b[link]'>Beranda</a> | $d[nama_kategori]";}


  //BLOG ///////////////////////////////////////////////////////////////////////////////////
  elseif($_GET['module']=='detailblog'){
  $detail	=mysql_query("SELECT * FROM blog,kategoriblog    
  WHERE kategoriblog.id_kategoriblog=blog.id_kategoriblog AND id_blog='$_GET[id]'");
  $d		= mysql_fetch_array($detail);
  
  echo "<a href='$b[link]'>Beranda</a> | 
  <a href=kategoriblog-$d[id_kategoriblog]-$d[kategoriblog_seo].html>$d[nama_kategoriblog]</a> | $d[judul]";}


  elseif($_GET['module']=='detailkategoriblog'){
  $detail	=mysql_query("SELECT nama_kategoriblog from kategoriblog where id_kategoriblog='$_GET[id]'");
  $d		= mysql_fetch_array($detail);
  echo "<a href='$b[link]'>Beranda</a> | $d[nama_kategoriblog]";}

  elseif($_GET['module']=='tag'){
  $detail	=mysql_query("SELECT * FROM tag WHERE id_tag=".abs((int)$_GET[idtag])."");
  $d		= mysql_fetch_array($detail);
  echo "<a href='$b[link]'>Beranda</a> | Tag: $d[nama_tag]";}

  elseif($_GET['module']=='semuablog'){
  echo "<a href='$b[link]'>Beranda</a> | Blog";}

  ?>
