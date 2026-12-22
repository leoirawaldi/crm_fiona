  
  
  
  <?php
  $module=$_GET['module'];
  if($module=='detailproduk'){
  $sql2 = @mysql_query("select deskripsi from produk where id_produk='$_GET[id]'");
  $k   = @mysql_fetch_array($sql2);
  $deskripsi = htmlentities(strip_tags($k['deskripsi']));}
  else{
  $deskripsi="$meta_deskripsi";}
  echo"$deskripsi";?>



  <?php
  $module=$_GET['module'];
  if($module=='detailblog'){
  $sql2 = @mysql_query("select isi_blog from blog where id_blog='$_GET[id]'");
  $k   = @mysql_fetch_array($sql2);
  $deskripsi = htmlentities(strip_tags($k['isi_blog']));}
  else{
  $deskripsi="$meta_deskripsi";}
  echo"$deskripsi";?>






   <?php
   $module=$_GET['module'];
   if($module=='detailagenda'){
   $sql2 = @mysql_query("select isi_agenda from agenda where id_agenda='$_GET[id]'");
   $k   = @mysql_fetch_array($sql2);
   $agenda = htmlentities(strip_tags($k['isi_agenda']));}
   echo"$k[tema]";?>


   <?php
   $module=$_GET['module'];
   if($module=='detailalbum'){
   $sql2 = @mysql_query("select deskripsi from album where id_album='$_GET[id]'");
   $k   = @mysql_fetch_array($sql2);
   $agenda = htmlentities(strip_tags($k['deskripsi']));}
   echo"$k[jdl_album]";?>


   <?php
   $module=$_GET['module'];
   if($module=='play'){
   $sql2 = @mysql_query("select keterangan from video where id_video='$_GET[id]'");
   $k   = @mysql_fetch_array($sql2);
   $agenda = htmlentities(strip_tags($k['keterangan']));}
   echo"$k[jdl_video]";?>



  <?php
  $module=$_GET['module'];
  if($module=='halamanstatis'){
  $sql2 = @mysql_query("select isi_halaman from halamanstatis where judul_seo='$_GET[judul]'");
  $k   = @mysql_fetch_array($sql2);
  $halaman = htmlentities(strip_tags($k['isi_halaman']));}
  echo"$k[judul]";?>


