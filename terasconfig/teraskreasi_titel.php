    
	
    
	
	
	<?php
    if (isset($_GET['id'])){
    $sql = mysql_query("select nama_produk from produk where id_produk='$_GET[id]'");
    $j   = mysql_fetch_array($sql);
    if ($j) {
    echo "$j[nama_produk]";} 
	
	else{
    $sql2 = mysql_query("select nama_website from identitas LIMIT 1");
    $j2   = mysql_fetch_array($sql2);
	echo ".:: $j2[nama_website] ::.";}}
		   
    else{
    $sql2 = mysql_query("select nama_website from identitas LIMIT 1");
    $j2   = mysql_fetch_array($sql2);
	echo ".:: $j2[nama_website] ::.";}
	?>
	
	
	
	
	
	<?php
    if (isset($_GET['id'])){
    $sql = mysql_query("select judul from blog where id_blog='$_GET[id]'");
    $j   = mysql_fetch_array($sql);
    if ($j) {
    echo "$j[judul]";} 
	
	else{
    $sql2 = mysql_query("select nama_website from identitas LIMIT 1");
    $j2   = mysql_fetch_array($sql2);
	echo "";}}
		   
    else{
    $sql2 = mysql_query("select nama_website from identitas LIMIT 1");
    $j2   = mysql_fetch_array($sql2);
	echo "";}
	?>



   <?php
   if (isset($_GET['id'])){
   $sql = mysql_query("select nama_kategori from kategori where id_kategori='$_GET[id]'");
   $j   = mysql_fetch_array($sql);
   if ($j) {
   echo "$j[nama_kategori]";}}
   ?>



   <?php
   if (isset($_GET['id'])){
   $sql = mysql_query("select nama_kategoriblog from kategoriblog where id_kategoriblog='$_GET[id]'");
   $j   = mysql_fetch_array($sql);
   if ($j) {
   echo "$j[nama_kategoriblog]";}}
   ?>

   <?php
   $module=$_GET['module'];
   if($module=='daftar'){
   echo"Pendaftaran Member";}?>


   <?php
   if (isset($_GET['id'])){
   $sql = mysql_query("select jdl_video from video where id_video='$_GET[id]'");
   $j   = mysql_fetch_array($sql);
   if ($j) {
   echo "$j[jdl_video]";}}
   ?>


   <?php
   if (isset($_GET['id'])){
   $sql = mysql_query("select tema from agenda where id_agenda='$_GET[id]'");
   $j   = mysql_fetch_array($sql);
   if ($j) {
   echo "$j[tema]";}}
   ?>



   <?php
   if (isset($_GET['id'])){
   $sql = mysql_query("select jdl_album from album where id_album='$_GET[id]'");
   $j   = mysql_fetch_array($sql);
   if ($j) {
   echo "$j[jdl_album]";}}
   ?>


   <?php
   if (isset($_GET['judul'])){
   $sql = mysql_query("select judul from halamanstatis where judul_seo='$_GET[judul]'");
   $j   = mysql_fetch_array($sql);
   if ($j) {
   echo "$j[judul]";}}
   ?>


   <?php
   $module=$_GET['module'];
   if($module=='semuaproduk'){
   echo"Produk";}?>


  <?php
   $module=$_GET['module'];
   if($module=='pemesanan'){
   echo"Order";}?>


   <?php
   $module=$_GET['module'];
   if($module=='semuaalbum'){
   echo"Galeri Foto";}?>
   
   <?php
   $module=$_GET['module'];
   if($module=='semuavideo'){
   echo"Video";}?>
  
   <?php
   $module=$_GET['module'];
   if($module=='semuadownload'){
   echo"Katalog";}?>
  
  
   <?php
   $module=$_GET['module'];
   if($module=='testimoni'){
   echo"Testimoni";}?>
  
   <?php
   $module=$_GET['module'];
   if($module=='keranjangbelanja'){
   echo"Keranjang Belanja";}?>
  
   <?php
   $module=$_GET['module'];
   if($module=='selesaibelanja'){
   echo"Selesai Belanja";}?>
  
  
   <?php
   $module=$_GET['module'];
   if($module=='lihatorder'){
   echo"Order Anda";}?>
  
  
  
   <?php
   $module=$_GET['module'];
   if($module=='semuablog'){
   echo"Blog";}?>
  
   
   <?php
   $module=$_GET['module'];
   if($module=='semuaagenda'){
   echo"Agenda";}?>
  
   
   <?php
   $module=$_GET['module'];
   if($module=='hubungikami'){
   echo"Hubungi Kami";}?>
  
   
   <?php
   $module=$_GET['module'];
   if($module=='profilkami'){
   echo"Tentang Kami";}?>
  
   <?php
   $module=$_GET['module'];
   if($module=='home'){
   echo"Home";}?>
  

   <?php
   $module=$_GET['module'];
   if($module=='lihatpoling'){
   echo"Polling";}?>
  
   <?php
   $module=$_GET['module'];
   if($module=='hasilpoling'){
   echo"Polling";}?>



   <?php
   $module=$_GET['module'];
   if($module=='login'){
   echo"Login Member";}?>


   <?php
   $module=$_GET['module'];
   if($module=='carabeli'){
   echo"Cara Pembelian";}?>


