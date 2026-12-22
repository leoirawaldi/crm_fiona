<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['passuser'])) {

    echo "
    <link href='../../css/stylesheet.css' rel='stylesheet' type='text/css'>
    <link rel='shortcut icon' href='../favicon.png' />";

    echo "
    <body class='special-page'>
    <div id='container'>
    
    <section id='error-number'>
    <center><div class='gembok'><img src='../../img/lock.png'></div></center>
    <h1>AKSES ILEGAL</h1>
    <p class='maaf'>Untuk mengakses modul, Anda harus login dahulu!</p><br/>
    </section>
    
    <section id='error-text'>
    <p><a class='tombol' href=../../index.php><b>LOGIN DISINI</b></a></p>
    </section>
    </div>";
} else {
    $cek = user_akses($_GET['module'], $_SESSION['sessid']);
    if ($cek == 1 || $_SESSION['leveluser'] == 'admin') {

        $aksi = "modul/mod_promo/aksi_promo.php";
        switch ($_GET['act']) {
            default:
                if (isset($_GET['msg'])) {
                    if ($_GET['msg'] == 'insert') {
                        echo "<div class='alert alert-success'>
                        <button data-dismiss='alert' class='close' type='button'>x</button>
                        <strong>Anda berhasil</strong> menambahkan Promo.
                        </div>";
                    } elseif ($_GET['msg'] == 'update') {
                        echo "<div class='alert alert-info'>
                        <button data-dismiss='alert' class='close' type='button'>x</button>
                        <strong>Anda berhasil</strong> meng-update Promo.
                        </div>";
                    } elseif ($_GET['msg'] == 'delete') {
                        echo "<div class='alert alert-error'>
                        <button data-dismiss='alert' class='close' type='button'>x</button>
                        <strong>Anda berhasil</strong> menghapus Promo.
                        </div>";
                    }
                }

                echo "
                <div class='workplace'>
                <form action='$aksi?module=promo&act=hapussemua' method='post'>
                <div class='row-fluid'>
                <div class='span12'>                    
                <div class='head'>
                <div class='isw-grid'></div>
                <h1>PROMO</h1>       
                
                <ul class='buttons'>
                <li class='ttLC' title='Control Panel'>
                <a href='#' class='isw-settings'></a>
                <ul class='dd-list'>
                <li><a href='?module=promo&act=tambahpromo'><span class='isw-plus'></span> Tambahkan Promo</a></li>
                <li><input type='submit' value='Hapus yang terseleksi' class='btn btn-warning' style='width: 150px; height: 30px;'></li>
                </ul>
                </li>
                </ul>     
                
                <div class='clear'></div>
                </div>
                
                <div class='block-fluid table-sorting'>
                <table cellpadding='0' cellspacing='0' width='100%' class='table' id='tSortable'>
                <thead>
                <tr>
                <th><center><input type='checkbox' name='checkall' class='checkall' /></center></th>
                <th><center>No.</center></th>
                <th><center>Gambar</center></th>
                <th>Judul Promo</th>
                <th><center>Tanggal</center></th>
                <th><center>Edit</center></th>
                <th><center>Hapus</center></th>
                </tr>
                </thead>";

                $p      = new Paging;
                $batas  = 10;
                $posisi = $p->cariPosisi($batas);

                $tampil = mysql_query("SELECT * FROM promo ORDER BY id_promo DESC LIMIT $posisi, $batas");
                $no = $posisi + 1;
                while ($r = mysql_fetch_array($tampil)) {
                    echo "
                    <tr> 
                    <td width='5%'><center><input type='checkbox' name='cek[]' value='$r[id_promo]'></center></td>
                    <td><center>$no</center></td>
                    
                    <td width=50><center>
                    <a class='fancybox' rel='group' href='../img_promo/$r[gambar]'>
                    <img src='../img_promo/small_$r[gambar]' width=50 class='ttLT'' title='Perbesar Gambar'></a>
                    </center></td>

                    <td>$r[judul_promo]</td>
                    <td><center>$r[tanggal_promo]</center></td>
                    
                    <td width='8%'>
                    <a href=?module=promo&act=editpromo&id=$r[id_promo]>
                    <center><img src='img/edit.png' class='tt' title='Edit Promo'></center></a>
                    </td>
                    
                    <td width='8%'>
                    <a href=javascript:confirmdelete('$aksi?module=promo&act=hapus&id=$r[id_promo]&namafile=$r[gambar]')>
                    <center><img src='img/hapus.png' class='tt' title='Hapus Promo'></center></a> 
                    </td>
                    </tr>";
                    $no++;
                }

                echo "</table></form>
                <div class='clear'></div>
                </div>
                </div>                                
                </div>            
                <div class='dr'><span></span></div>";

                $jmldata = mysql_num_rows(mysql_query("SELECT * FROM promo"));
                $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
                $linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
                echo "<div class='pagination'>$linkHalaman</div>";
                break;

            case "tambahpromo":
                echo "
                <div class='workplace'>
                <div class='row-fluid'>
                
                <div class='span12'>
                <div class='head'>
                <div class='isw-documents'></div>
                <h1>Tambahkan Promo</h1>
                <div class='clear'></div>
                </div>
                
                <div class='block-fluid'>             
                <form method=POST action='$aksi?module=promo&act=input' enctype='multipart/form-data'>
                        
                <div class='row-form'>
                <div class='span3'>Judul Promo</div>
                <div class='span9'><input type=text name='judul_promo'></div>
                <div class='clear'></div>
                </div>    

                <div class='row-form'>
                <div class='span3'>Tanggal</div>
                <div class='span9'><input type=date name='tanggal_promo'></div>
                <div class='clear'></div>
                </div>    

                <div class='row-form'>
                <div class='span3'>Gambar</div>
                <div class='span9'><input type=file name='fupload'></div>
                <div class='clear'></div>
                </div>    

                <div class='row-form'>
                <div class='span3'></div>
                <div class='span9'>
                <button type='submit' class='btn btn-primary'>Simpan</button>
                <button type='button' class='btn btn-danger' onclick='self.history.back()'>Batal</button>
                </div>
                <div class='clear'></div>
                </div>    

                </form>
                </div>
                </div>                                
                </div>            
                <div class='dr'><span></span></div>";
                break;

            case "editpromo":
                $edit = mysql_query("SELECT * FROM promo WHERE id_promo='$_GET[id]'");
                $r    = mysql_fetch_array($edit);

                echo "
        <div class='workplace'>
        <div class='row-fluid'>
        
        <div class='span12'>
        <div class='head'>
        <div class='isw-documents'></div>
        <h1>Edit Promo</h1>
        <div class='clear'></div>
        </div>
        
        <div class='block-fluid'>             
        <form method=POST action='$aksi?module=promo&act=update' enctype='multipart/form-data'>
        <input type=hidden name=id value='$r[id_promo]'>
                
        <div class='row-form'>
        <div class='span3'>Judul Promo</div>
        <div class='span9'><input type=text name='judul_promo' value='$r[judul_promo]'></div>
        <div class='clear'></div>
        </div>    

        <div class='row-form'>
        <div class='span3'>Tanggal</div>
        <div class='span9'><input type=date name='tanggal_promo' value='$r[tanggal_promo]'></div>
        <div class='clear'></div>
        </div>    

        <div class='row-form'>
        <div class='span3'>Gambar</div>
        <div class='span9'>
            <img src='../img_promo/small_$r[gambar]' width='120'><br>
            <input type=file name='fupload'>
            <small>*) Apabila gambar tidak diubah, dikosongkan saja.</small>
        </div>
        <div class='clear'></div>
        </div>    

        <div class='row-form'>
        <div class='span3'></div>
        <div class='span9'>
        <button type='submit' class='btn btn-primary'>Update</button>
        <button type='button' class='btn btn-danger' onclick='self.history.back()'>Batal</button>
        </div>
        <div class='clear'></div>
        </div>    

        </form>
        </div>
        </div>                                
        </div>            
        <div class='dr'><span></span></div>";
                break;
        }
    }
}
