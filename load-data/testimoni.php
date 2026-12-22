	
	<?php
	include "../config/koneksi.php";
	include "../config/fungsi_indotgl.php";
	include "../config/class_paging.php";
	include "../config/fungsi_combobox.php";
	include "../config/library.php";
	include "../config/fungsi_autolink.php";
	include "../config/fungsi_badword.php";
	include "../config/fungsi_timeago.php";
	
	
	$offset = is_numeric($_POST['offset']) ? $_POST['offset'] : die();
	$postnumbers = is_numeric($_POST['number']) ? $_POST['number'] : die();
	 $testi=mysql_query("SELECT * FROM testimoni WHERE dibaca='Y' ORDER BY id_testimoni DESC  LIMIT  ".$postnumbers." OFFSET ".$offset);
	
	
  while($t=mysql_fetch_array($testi)){
  $tgl = tgl_indo($t[tanggal]); 
  $grav_url = 'http://www.gravatar.com/avatar/' . md5( strtolower( trim( $t[email] ) ) ) . '?d=' . urlencode( $default ) . '&s=' .
  $size;;
	
	

	
	
	
	 echo " <div class='dvision'>
  <div class='feedback'>
  <img src='$grav_url' width='60' alt='$t[nama]'>
  <div>
  <h4>$t[nama]</h4>
  <span>$t[kota] - $tgl</span>
  <p>$t[pesan]</p></div></div></div>";}?>
  
  
  
  
  
  
  
  
  