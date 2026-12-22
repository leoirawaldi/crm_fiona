 
 
  <?php
  $sid = session_id();
  $rzl1= mysql_query("SELECT SUM(jumlah*(harga-(diskon/100)*harga)) as total,SUM(jumlah) as totaljumlah FROM orders_temp, produk 
  WHERE id_session='$sid' AND orders_temp.id_produk=produk.id_produk");
  while($r=mysql_fetch_array($rzl1)){
  if ($r['totaljumlah'] != ""){
  $total_rp    =  number_format(($r['total']),0,",",".");

 
  echo "
  <a id='cart-link' href='#cart' title='Keranjang Belanja'>($r[totaljumlah]) Item - Rp. $total_rp</a>
  <div id='cart-panel'>
  <div class='item-cart'>
  <table>
  <tbody>";
  
  $rzl2 = mysql_query("SELECT * FROM orders_temp, produk 
  WHERE id_session='$sid' AND orders_temp.id_produk=produk.id_produk");
  while($r=mysql_fetch_array($rzl2)){
	 
  $disc        = ($r[potongan]/100)*$r[harga];
  $hargadisc   = number_format(($r[harga]-$disc),0,",",".");
  $harga       = format_rupiah($r[harga]);
	
	
  echo " 
  
  <tr>
  <td class='image'>
  <a href='img_produk/$r[gambar]' rel='prettyPhoto[mixed]' title='Rp. $hargadisc'>
  <img width='60' height='60' src='img_produk/small_$r[gambar]' alt='$r[nama_produk]' title='$r[nama_produk]'></a>
  </td>

  <td class='name'><a href='img_produk/$r[gambar]' rel='prettyPhoto[mixed]' title='Rp. $hargadisc'>$r[nama_produk]</a></td>
  
  <td class='quantity'>x&nbsp;$r[jumlah]</td>
  
  
  <td class='total'>Rp. $hargadisc</td>
  </tr> ";}
  
  
   $sid = session_id();
   $rzl3 = mysql_query("SELECT SUM(jumlah*(harga-(diskon/100)*harga)) as total,SUM(jumlah) as totaljumlah FROM orders_temp, produk 
   WHERE id_session='$sid' AND orders_temp.id_produk=produk.id_produk");
   while($r=mysql_fetch_array($rzl3)){
   if ($r['totaljumlah'] != ""){
   $total_rp    =  number_format(($r['total']),0,",",".");
 
  echo " 
  </tbody>
  </table>
  <table>
  <tbody>
  <tr>
  <td class='textright'>Total:</td>
  <td class='textright'><b>Rp. $total_rp,-</b></td>
  </tr>
  </tbody>
  </table>   ";}}
  
  echo "
  <div class='buttoncart'>
  <a href='selesai-belanja.html'>Selesai Belanja</a>
  </div>
  </div> ";}
   
   
  else{
  echo "<a id='cart-link' href='#cart' title='Cart'>0 Items - Rp. 0,-</a>
  <div id='cart-panel'>
  <div class='item-cart'>
  <div class='buttoncart'>
  <a href='semua-produk.html'>Keranjang Belanja Masih Kosong</a>
  </div>
  </div>";}}
   
  ?>
  


  