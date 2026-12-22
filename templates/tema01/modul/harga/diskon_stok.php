   
   <?php
	
	$harga     =  number_format(($r[harga]),0,",",".");
    $disc      = ($r[diskon]/100)*$r[harga];
    $hargadisc = number_format(($r[harga]-$disc),0,",",".");

    $d=$r['diskon'];
    $hargatetap="
	<small>Rp. $hargadisc</small></span>";
		  
		  
    $hargadiskon="
    <small class='sale'>Rp. $harga</small>&nbsp;&nbsp;<small>Rp. $hargadisc</small></span>
    <span class='sale'>$r[diskon]%</span>";
	
	
    if ($d!= "0"){
    $divharga=$hargadiskon;}
	
	else{
    $divharga=$hargatetap;}  


    //TOMBOL////////////////////////////
    $stok=$r['stok'];
    $tombolbeli="
    <a href=\"aksi.php?module=keranjang&act=tambah&id=$r[id_produk]\" class='cart tip' title='Beli Produk'></a>";
	
	
	
    $tombolhabis="
    <a href=\"#\" class='habis tip' title='Produk Habis'></a>";
  
    if ($stok!= "0"){
    $tombol=$tombolbeli;
    }else{
    $tombol=$tombolhabis;
    } 
    ?>


   



