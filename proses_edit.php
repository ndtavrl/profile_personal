<?php 
 
include("config.php"); 
 
// cek apakah tombol simpan sudah diklik atau blum? 
if(isset($_POST['simpan'])){ 
 
    // ambil data dari formulir 
    $id = $_POST['id']; 
    $nama = $_POST['NamaPelanggan']; 
    $alamat = $_POST['alamat'];
    $menu = $_POST['Menu']; 
    $metodepembayaran = $_['metodepembayaran']; 
    $jumlah = $_POST['jumlah']; 
 
    // buat query update 
    $sql = "UPDATE pelanggan SET NamaPelanggan='$nama', alamat='$alamat', 
    Menu='$menu', metodepembayaran='$pembayaran', jumlah='$jumlah', WHERE 
id=$id"; 
    $query = mysqli_query($db, $sql); 
 
    // apakah query update berhasil? 
    if( $query ) { 
        // kalau berhasil alihkan ke halaman list-siswa.php 
        header('Location: list_pelanggan.php'); 
    } else { 
        // kalau gagal tampilkan pesan 
        die("Gagal menyimpan perubahan..."); 
    } 
 
 
} else { 
    die("Akses dilarang..."); 
} 
 
?> 