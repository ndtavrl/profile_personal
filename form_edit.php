<?php 
include("config.php");
 
// kalau tidak ada id di query string 
if( !isset($_GET['id']) ){ 
    header('Location: list_pelanggan.php'); 
} 
 
//ambil id dari query string 
$id = $_GET['id']; 
 
// buat query untuk ambil data dari database 
$sql = "SELECT * FROM pelanggan WHERE id=$id"; 
$query = mysqli_query($db, $sql); 
$siswa = mysqli_fetch_assoc($query); 
 
// jika data yang di-edit tidak ditemukan 
if( mysqli_num_rows($query) < 1 ){ 
    die("data tidak ditemukan..."); 
} 
 
?> 
 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Formulir edit pemesanan | dtacafe</title> 
</head> 
 
<body> 
    <header> 
        <h3>Formulir Edit Pemesanan</h3> 
    </header> 
 
    <form action="proses_edit.php" method="POST"> 
 
        <fieldset> 
 
            <input type="hidden" name="id" value="<?php echo $toko_martabak['id'] 
?>" /> 
 
        <p> 
            <label for="nama">Nama: </label> 
            <input type="text" name="nama" placeholder="nama lengkap" 
value="<?php echo $pelanggan['nama'] ?>" /> 
        </p> 
        <p> 
            <label for="alamat">Alamat: </label> 
            <textarea name="alamat"><?php echo $pelanggan['alamat'] 
?></textarea> 
        </p> 
        <p> 
            <label for="metode_pembayaran">pembayaran: </label> 
            <?php $pembayaran = $pelanggan['metode_pembayaran']; ?> 
            <label><input type="radio" name="metode_pembayaran" value="tunai"
             <?php echo ($pembayaran == 'tunai') ? "checked": "checked" ?>> tunai</label> 
            <label><input type="radio" name="metode_pembayaran" 
value="dana" <?php echo ($pembayaran == 'dana') ? "checked": "checked" ?>> dana</label> 
        </p> 
        <p> 
        <label for="menu">menu: </label> 
            <?php $menu = $pelanggan['menu']; ?> 
            <select name="menu"> 
                <option <?php echo ($menu == 'keju susu') ? "selected": "" 
?>>keju susu</option> 
                <option <?php echo ($menu == 'blueberry') ? "selected": "" 
?>>blueberry</option> 
                <option <?php echo ($menu == 'coklat') ? "selected": "" 
?>>coklat</option> 
                <option <?php echo ($menu == 'coklat kacang') ? "selected": "" 
?>>coklat kacang</option> 
                <option <?php echo ($menu == 'oreo') ? "selected": "" 
?>>oreo</option> 
            </select> 
        </p> 
        <p> 
            <label for="jumlah">jumlah: </label> 
            <input type="text" name="jumlah" placeholder="jumlah"
             value="<?php echo $pelanggann['jumlah'] ?>" /> 
        </p> 
        <p> 
            <input type="submit" value="Simpan" name="simpan" /> 
        </p> 
 
        </fieldset> 
 
 
    </form> 
 
    </body> 
</html>