
  <?php
  if (isset($_GET['id'])){
  $sql = mysql_query("SELECT * from produk where id_produk='$_GET[id]'");
  $j   = mysql_fetch_array($sql);
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  echo "$iden[url]/img_produk/$j[gambar]";}
  
  else{
		echo "terasKreasi_logo.jpg";}
  ?>

