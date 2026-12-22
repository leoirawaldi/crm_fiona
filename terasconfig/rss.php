<?php
  include "config/koneksi.php";
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  $logo=mysql_fetch_array(mysql_query("SELECT * FROM logo"));
  $sql = mysql_query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT 10");

  $file = fopen("rss.xml", "w");

  fwrite($file, '<?xml version="1.0"?> 
  <rss version="2.0">');

  fwrite($file, "<channel> 
				<title>$iden[nama_website]</title> 
				<link>$iden[url]</link> 
				<image>
				<url>$iden[url]/img_logo/$logo[gambar]</url>
				<link>$logo[url]</link>
				<width>100</width>
				<height>35</height>
				</image>
				<language>id-id</language>");

  while($r=mysql_fetch_array($sql)){
 // $deskripsi = htmlentities(strip_tags(nl2br($sql))); 
  $isi   = substr(@$deskripsi,0,500); 
 $isi   = substr(@$deskripsi,0,strrpos($isi," ")); 

  fwrite($file, "<item>
                 <title>$r[nama_produk]</title>
                 <link>$iden[url]/produk-$r[id_produk]-$r[produk_seo].html</link>
                 <description>$isi ...</description>
                 </item>");}

  fwrite($file, "</channel></rss>");
  fclose($file);
  ?>
