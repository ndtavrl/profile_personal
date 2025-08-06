<!DOCTYPE html> 
<html> 
<head> 
<title>Formulir Pemesanan Martabak Manis | dtacafe</title> 
</head> 
<body> 
<header> 
<h3>Formulir Pemesanan Martabak manis</h3> 
</header> 
<form action="proses_pendaftaran.php" method="POST"> 
<fieldset> 
<p> 
    <label for="NamaPelanggan">Nama: </label> 
    <input type="text" name="NamaPelanggan" placeholder="nama lengkap" /> 
</p> 
<p> 
    <label for="Alamat">Alamat: </label> 
    <textarea name="Alamat"></textarea> 
</p> 
<p> 
    <label for="metodepembayaran"> Pembayaran: </label> 
    <label><input type="radio" name="metodepembayaran" value="tunai"> tunai</label> 
    <label><input type="radio" name="metodepembayaran" value="dana"> dana</label> 
</p> 
<p> 
    <label for="Menu">Menu: </label> 
    <select name="Menu"> 
        <option>Keju susu</option> 
        <option>Blueberry</option> 
        <option>Coklat</option> 
        <option>Coklat kacang</option> 
        <option>Oreo</option> 
    </select> 
</p> 
<p> 
    <label for="jumlah">jumlah: </label> 
    <input type="text" name="jumlah" placeholder="jumlah" /> 
</p> 
<p> 
    <input type="submit" value="daftar" name="daftar" /> 
</p>

        </fieldset> 
 
    </form> 
 
    </body> 
</html> 