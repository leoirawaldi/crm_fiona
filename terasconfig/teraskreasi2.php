 
 
 
  <?php
  if (isset($_GET['nama_produk'])){
  $sql = mysql_query("select nama_produk from produk where id_produk='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[nama_produk]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>

 
 
 
  <?php
  if (isset($_GET['judul'])){
  $sql = mysql_query("select judul from blog where id_blog='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[judul]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>


  <?php
  if (isset($_GET['nama_kategoriblog'])){
  $sql = mysql_query("select nama_kategoriblog from kategoriblog where id_kategoriblog='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[nama_kategoriblog]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>


  <?php
  if (isset($_GET['nama_kategoridownload'])){
  $sql = mysql_query("select nama_kategoridownload from kategoridownload where id_kategoridownload='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[nama_kategoridownload]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>



 
  <?php
  if (isset($_GET['tema'])){
  $sql = mysql_query("select tema from agenda where id_agenda='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[tema]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>


  <?php
  if (isset($_GET['jdl_video'])){
  $sql = mysql_query("select jdl_video from video where id_video='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[jdl_video]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>




  <?php
  if (isset($_GET['jdl_album'])){
  $sql = mysql_query("select jdl_album from album where id_album='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[jdl_album]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>


  <?php
  if (isset($_GET['judul'])){
  $sql = mysql_query("select judul from halamanstatis where judul_seo='$_GET[judul]'");
  $j   = mysql_fetch_array($sql);
  echo "$j[jdl_album]";}
  else{
  $sql2 = mysql_query("select meta_keyword from identitas LIMIT 1");
  $j2   = mysql_fetch_array($sql2);
  echo "$j2[meta_keyword]";}
  ?>

