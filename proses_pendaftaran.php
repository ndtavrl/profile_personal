<?php 

include("config.php"); 

if(isset($_POST['daftar'])){ 

    // ambil data dari formulir 
    $nama = $_POST['NamaPelanggan']; 
    $alamat = $_POST['Alamat']; 
    $menu = $_POST['Menu']; 
    $metodepembayaran = $_POST['metodepembayaran']; 
    $jumlah = $_POST['jumlah']; 

    // buat query 
    $sql = "INSERT INTO pelanggan (NamaPelanggan, Alamat, Menu, metodepembayaran, jumlah) VALUES ('$nama', '$alamat', '$menu', '$metodepembayaran', '$jumlah')"; 
    $query = mysqli_query($db,$sql); 
    
    if($query) { 
        header('Location: index.php?status=sukses'); 
    } else { 
        header('Location: index.php?status=gagal'); 
    }

} else { 
    die("Akses dilarang..."); 
} 
?>
