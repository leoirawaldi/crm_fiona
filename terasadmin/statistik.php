
<div class="row-fluid">






<div class="span4"> 
<div class="wBlock red clearfix"> 
<div class="dSpace">
<?php
$sorder=mysql_query("select * from orders");
$torder=mysql_num_rows($sorder);
$sorder1=mysql_query("select * from orders where status_order='Baru'");
$torder1=mysql_num_rows($sorder1);
$selisihorder=$torder-$torder1;
?>
<h3>Statistik Order</h3>
<span class="mChartBar" sparkType="bar" sparkBarColor="white"><!--130,190,260,230,290,400,340,360,390--></span>
<span class="number"><?php echo"$torder"; ?></span> 
</div>

<div class="rSpace">
<span><?php echo"$torder"; ?> <b>Total Invoice</b></span>
<span><?php echo"$torder1"; ?> <b>Belum Lunas</b></span>
<span><?php echo"$selisihorder"; ?> <b>Lunas</b></span>
</div> 
</div> 
</div> 



<div class="span4"> 
<?php
$cus=mysql_query("select distinct id_kustomer from orders")or die(mysql_error());
$jcus=mysql_num_rows($cus);

$tcus=mysql_query("select * from kustomer ");
$tjcus=mysql_num_rows($tcus);

$selisih=$tjcus-$jcus;
?>
<div class="wBlock green clearfix"> 
<div class="dSpace">
<h3>Statistik Member</h3>
<span class="mChartBar" sparkType="bar" sparkBarColor="white"><!--5,10,15,20,23,21,25,20,15,10,25,20,10--></span>
<span class="number"><?php echo" $tjcus"; ?> </span> 
</div>
<div class="rSpace">
<span><?php echo"$tjcus"; ?> <b>Total Member</b></span>
<span><?php echo"$jcus"; ?> <b> Member Aktif</b></span>
<span><?php echo"$selisih"; ?> <b>Member Pasif</b></span>
</div> 
</div> 
</div>



<div class="span4"> 
<?php
$qstatistik=mysql_num_rows(mysql_query("select * from modul where nama_modul='Statistik User' and publish='Y'"));
$ip = $_SERVER['REMOTE_ADDR']; 
$tanggal = date("Ymd"); 
$waktu = time(); 
$s = mysql_query("SELECT * FROM statistik WHERE ip='$ip' AND tanggal='$tanggal'");
if(mysql_num_rows($s) == 0){
mysql_query("INSERT INTO statistik(ip, tanggal, hits, online) VALUES('$ip','$tanggal','1','$waktu')");
} 
else{
mysql_query("UPDATE statistik SET hits=hits+1, online='$waktu' WHERE ip='$ip' AND tanggal='$tanggal'");
}
$pengunjung = mysql_num_rows(mysql_query("SELECT * FROM statistik WHERE tanggal='$tanggal' GROUP BY ip"));
$totalpengunjung = mysql_result(mysql_query("SELECT COUNT(hits) FROM statistik"), 0); 
$hits = mysql_fetch_assoc(mysql_query("SELECT SUM(hits) as hitstoday FROM statistik WHERE tanggal='$tanggal' GROUP BY tanggal")); 
$totalhits = mysql_result(mysql_query("SELECT SUM(hits) FROM statistik"), 0); 
$tothitsgbr = mysql_result(mysql_query("SELECT SUM(hits) FROM statistik"), 0); 
$bataswaktu = time() - 300;
$pengunjungonline = mysql_num_rows(mysql_query("SELECT * FROM statistik WHERE online > '$bataswaktu'"));
$path = "counter/";
$ext = ".png";
$tothitsgbr = sprintf("%06d", $tothitsgbr);
for ( $i = 0; $i <= 9; $i++ ){
$tothitsgbr = str_replace($i, "<img src='$path$i$ext' alt='$i'>", $tothitsgbr);
}
?> 
<div class="wBlock blue clearfix">
<div class="dSpace">
<h3>Statistik Pengunjung</h3>
<span class="mChartBar" sparkType="bar" sparkBarColor="white"><!--240,234,150,290,310,240,210,400,320,198,250,222,111,240,221,340,250,190--></span>
<span class="number"><?php echo"$totalhits ";?></span>
</div>
<div class="rSpace"> 
<span><?php echo"$pengunjungonline";?> <b>Pengunjung Online</b></span> 
<span><?php echo"$pengunjung ";?><b>Pengunjung Hari ini</b></span>
<span><?php echo"$totalpengunjung";?> <b> Total Pengunjung </b></span>
</div>
</div> 
</div> 





</div> 

