<?php include("config.php"); ?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Pemesanan martabak | dtacafe</title> 
</head> 
 
<body> 
    <header> 
        <h3>Pelanggan yang sudah memesan</h3> 
    </header> 
 
    <nav> 
        <a href="form_daftar.php">[+] Tambah Baru</a> 
    </nav> 
 
    <br> 
 
    <table border="1"> 
    <thead> 
        <tr> 
            <th>No</th> 
            <th>Nama</th> 
            <th>Alamat</th> 
            <th>Pembayaran</th> 
            <th>Menu</th> 
            <th>Jumlah</th> 
            <th>Tindakan</th> 
        </tr> 
    </thead> 
    <tbody> 
 
        <?php 
        $sql = "SELECT * FROM pelanggan"; 
        $query = mysqli_query($db, $sql); 
        while($pelanggan = mysqli_fetch_array($query)){ 
            echo "<tr>"; 
 
            echo "<td>".$pelanggan['id']."</td>"; 
            echo "<td>".$pelanggan['NamaPelanggan']."</td>"; 
            echo "<td>".$pelanggan['Alamat']."</td>"; 
            echo "<td>".$pelanggan['metodepembayaran']."</td>"; 
            echo "<td>".$pelanggan['Menu']."</td>"; 
            echo "<td>".$pelanggan['jumlah']."</td>"; 
 
            echo "<td>"; 
            echo "<a href='form_edit.php?id=".$pelanggan['id']."'>Edit</a> | 
"; 
            echo "<a href='hapus.php?id=".$pelanggan['id']."'>Hapus</a>"; 
            echo "</td>"; 
 
            echo "</tr>"; 
        } 
        ?> 
 
    </tbody> 
    </table> 
 
    <p>Total: <?php echo mysqli_num_rows($query) ?></p> 
 
    </body> 
</html> 