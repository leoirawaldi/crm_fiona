  
  
  
  <?php
  $sq = mysql_query("SELECT * from produk where id_produk='".$val->validasi($_GET['id'],'sql')."'");
  $n = mysql_fetch_array($sq);
  $iden=mysql_fetch_array(mysql_query("SELECT * FROM identitas"));
  echo "$iden[url]/produk-$n[id_produk]-$n[produk_seo].html";?>
		

