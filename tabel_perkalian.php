<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Kalkulator MEMEKKK ANJG</h2>
        <form method="POST" action=""> <!--tidak perlu pakai action kalau di satu halaman bikin kalulator-->
            <label>Nilai A :</label>
            <input type="text" name="a">
            <label>Nilai B :</label>
            <input type="text" name="b">

            <label for="">Pilih Operasi :</label>
            <select name="operator">
                <option value="tambah">Penjumlahan (+)</option>
                <option value="kurang">Pengurangan (-)</option>
                <option value="kali">Perkalian (x)</option>
                <option value="bagi">Pembagian (/)</option>
                <option value="persen">Persenan (%)</option>
            </select>

            <input type="submit" name="hitung" value="Submit">
        </form>

        <?php
        //Mengecek tombol 'hitung' sudah di klik
        if(isset($_POST['hitung'])) {
            //ambil nilai input dari form nilai a dan b (name="a") dan operator yang ada di select (name="operator")
            $a = floatval($_POST['a']);     //mengambil nilai a dari name label input
            $b = floatval($_POST['b']);     //mengambil nilai b dari name label input
            $op = $_POST['operator'];       //ambil operator yang di pilih di <select name="operator">

            //membuat variabel hasil dan simbol untuk di gunakan memproses kalkulator di codingan PHP 
            $hasil = 0;
            $simbol = "";

            //lakukan perhitungan sesuai operator > option = tambah bagi kurang dll
            switch  ($op) {
                case 'tambah':
                    $hasil = $a + $b;
                    $simbol = "+";
                    break;
                case 'kurang':
                    $hasil = $a - $b;
                    $simbol = "-";
                    break;
                case 'kali':
                    $hasil = $a * $b;
                    $simbol = "x";
                    break;
                case 'bagi':
                    $hasil = $b !=0 ? $a / $b : "tidak bisa di bagi 0";
                    $simbol = "/";
                    break;
                case 'persen':
                    $hasil = $a % $b;
                    $simbol = "%";
                    break;
            } 
            
            echo "<div class='result'><h3>Hasil:</h2>";
            echo "<h3>$a $simbol $b = <strong>$hasil</strong></h3></div>";
        }
        ?>
    </div>
    
</body>
</html>