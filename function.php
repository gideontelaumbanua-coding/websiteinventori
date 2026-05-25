<?php

// ================= SESSION =================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ================= KONEKSI DATABASE =================
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

if (!$conn) {
    die("Koneksi Database Gagal");
}



// ================= LOGIN =================
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $cekdatabase = mysqli_query($conn,
    "SELECT * FROM login WHERE email='$email' AND password='$password'");

    $hitung = mysqli_num_rows($cekdatabase);

    if($hitung > 0){

        $_SESSION['log'] = 'True';
        header('location:index.php');

    } else {

        echo '
        <script>
            alert("Email atau Password Salah");
            window.location.href="login.php";
        </script>
        ';
    }
}



// ================= TAMBAH BARANG BARU =================
if(isset($_POST['addnewbarang'])){

    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];
    $hargabeli = $_POST['hargabeli'];
    $hargajual = $_POST['hargajual'];

    $addtotable = mysqli_query($conn,"
        INSERT INTO stok
        (namabarang, deskripsi, stok, hargabeli, hargajual)
        VALUES
        ('$namabarang','$deskripsi','$stok','$hargabeli','$hargajual')
    ");

    $idbarangbaru = mysqli_insert_id($conn);

    $tanggal = date('Y-m-d H:i:s');

    mysqli_query($conn,"
        INSERT INTO masuk
        (idbarang, tanggal, qty, keterangan)
        VALUES
        ('$idbarangbaru','$tanggal','$stok','Stok Awal')
    ");

    if($addtotable){

        echo '
        <script>
            alert("Barang berhasil ditambahkan");
            window.location.href="index.php";
        </script>
        ';

    } else {

        echo '
        <script>
            alert("Gagal menambahkan barang");
            window.location.href="index.php";
        </script>
        ';
    }
}



// ================= BARANG MASUK =================
if(isset($_POST['barangmasuk'])){

    $barangnya = $_POST['barangnya'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstoksekarang = mysqli_query($conn,
    "SELECT * FROM stok WHERE idbarang='$barangnya'");

    $ambildatanya = mysqli_fetch_array($cekstoksekarang);

    $stoksekarang = $ambildatanya['stok'];

    $tambahkanstoksekarangdenganquantity = $stoksekarang + $qty;

    $addtomasuk = mysqli_query($conn,
    "INSERT INTO masuk (idbarang, keterangan, qty)
    VALUES('$barangnya','$penerima','$qty')");

    $updatestokmasuk = mysqli_query($conn,
    "UPDATE stok SET stok='$tambahkanstoksekarangdenganquantity'
    WHERE idbarang='$barangnya'");

    if($addtomasuk && $updatestokmasuk){

        echo '
        <script>
            alert("Barang Masuk Berhasil");
            window.location.href="masuk.php";
        </script>
        ';

    } else {

        echo '
        <script>
            alert("Gagal");
            window.location.href="masuk.php";
        </script>
        ';
    }
}



// ================= EDIT BARANG MASUK =================
if(isset($_POST['updatebarangmasuk'])){

    $idm = $_POST['idmasuk'];
    $idb = $_POST['idbarang'];

    $qtybaru = $_POST['qty'];
    $keterangan = $_POST['keterangan'];

    $cekdata = mysqli_query($conn,
    "SELECT * FROM masuk WHERE idmasuk='$idm'");

    $data = mysqli_fetch_array($cekdata);

    $qtylama = $data['qty'];

    $selisih = $qtybaru - $qtylama;

    $cekstok = mysqli_query($conn,
    "SELECT * FROM stok WHERE idbarang='$idb'");

    $stokdata = mysqli_fetch_array($cekstok);

    $stoksekarang = $stokdata['stok'];

    $stokbaru = $stoksekarang + $selisih;

    mysqli_query($conn,
    "UPDATE stok SET stok='$stokbaru'
    WHERE idbarang='$idb'");

    $update = mysqli_query($conn,
    "UPDATE masuk SET
    qty='$qtybaru',
    keterangan='$keterangan'
    WHERE idmasuk='$idm'");

    if($update){

        echo '
        <script>
            alert("Data barang masuk berhasil diupdate");
            window.location.href="masuk.php";
        </script>
        ';

    } else {

        echo '
        <script>
            alert("Gagal update");
            window.location.href="masuk.php";
        </script>
        ';
    }
}



// ================= HAPUS BARANG MASUK =================
if(isset($_POST['hapusbarangmasuk'])){

    $idm = $_POST['idmasuk'];
    $idb = $_POST['idbarang'];
    $qty = $_POST['qty'];

    $cekstok = mysqli_query($conn,
    "SELECT * FROM stok WHERE idbarang='$idb'");

    $datastok = mysqli_fetch_array($cekstok);

    $stoksekarang = $datastok['stok'];

    $stokbaru = $stoksekarang - $qty;

    mysqli_query($conn,
    "UPDATE stok SET stok='$stokbaru'
    WHERE idbarang='$idb'");

    $hapus = mysqli_query($conn,
    "DELETE FROM masuk WHERE idmasuk='$idm'");

    if($hapus){

        echo '
        <script>
            alert("Data barang masuk berhasil dihapus");
            window.location.href="masuk.php";
        </script>
        ';

    } else {

        echo '
        <script>
            alert("Gagal menghapus");
            window.location.href="masuk.php";
        </script>
        ';
    }
}



// ================= BARANG KELUAR =================
if(isset($_POST['barangkeluar'])){

    $barangnya = $_POST['barangnya'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstoksekarang = mysqli_query($conn,
    "SELECT * FROM stok WHERE idbarang='$barangnya'");

    $ambildatanya = mysqli_fetch_array($cekstoksekarang);

    $stoksekarang = $ambildatanya['stok'];

    if($stoksekarang >= $qty){

        $kurangkanstoksekarangdenganquantity = $stoksekarang - $qty;

        $addtokeluar = mysqli_query($conn,
        "INSERT INTO keluar (idbarang, penerima, qty)
        VALUES('$barangnya','$penerima','$qty')");

        $updatestokkeluar = mysqli_query($conn,
        "UPDATE stok SET stok='$kurangkanstoksekarangdenganquantity'
        WHERE idbarang='$barangnya'");

        if($addtokeluar && $updatestokkeluar){

            echo '
            <script>
                alert("Barang Keluar Berhasil");
                window.location.href="keluar.php";
            </script>
            ';

        } else {

            echo '
            <script>
                alert("Gagal");
                window.location.href="keluar.php";
            </script>
            ';
        }

    } else {

        echo '
        <script>
            alert("Stok Tidak Cukup");
            window.location.href="keluar.php";
        </script>
        ';
    }
}

// ================= EDIT BARANG KELUAR =================
if(isset($_POST['updatebarangkeluar'])){

    $idkeluar = $_POST['idkeluar'];
    $idbarang = $_POST['idbarang'];
    $qtybaru = $_POST['qty'];
    $penerima = $_POST['penerima'];

    // Ambil data lama
    $ambilData = mysqli_query($conn,"
        SELECT * FROM keluar
        WHERE idkeluar='$idkeluar'
    ");

    $dataLama = mysqli_fetch_array($ambilData);

    $qtylama = $dataLama['qty'];

    // Ambil stok sekarang
    $ambilStok = mysqli_query($conn,"
        SELECT * FROM stok
        WHERE idbarang='$idbarang'
    ");

    $stokData = mysqli_fetch_array($ambilStok);

    $stokSekarang = $stokData['stok'];

    // Hitung stok baru
    $selisih = $qtybaru - $qtylama;

    if($stokSekarang >= $selisih){

        $stokBaru = $stokSekarang - $selisih;

        mysqli_query($conn,"
            UPDATE keluar
            SET qty='$qtybaru',
                penerima='$penerima'
            WHERE idkeluar='$idkeluar'
        ");

        mysqli_query($conn,"
            UPDATE stok
            SET stok='$stokBaru'
            WHERE idbarang='$idbarang'
        ");

        echo '
        <script>
            alert("Data berhasil diupdate");
            window.location.href="keluar.php";
        </script>
        ';

    } else {

        echo '
        <script>
            alert("Stok tidak mencukupi");
            window.location.href="keluar.php";
        </script>
        ';
    }
}



// ================= HAPUS BARANG KELUAR =================
if(isset($_POST['hapusbarangkeluar'])){

    $idkeluar = $_POST['idkeluar'];
    $idbarang = $_POST['idbarang'];
    $qty = $_POST['qty'];

    // Ambil stok sekarang
    $ambilstok = mysqli_query($conn,"
        SELECT * FROM stok
        WHERE idbarang='$idbarang'
    ");

    $datastok = mysqli_fetch_array($ambilstok);

    $stoksekarang = $datastok['stok'];

    $stokbaru = $stoksekarang + $qty;

    // Hapus data keluar
    mysqli_query($conn,"
        DELETE FROM keluar
        WHERE idkeluar='$idkeluar'
    ");

    // Kembalikan stok
    mysqli_query($conn,"
        UPDATE stok
        SET stok='$stokbaru'
        WHERE idbarang='$idbarang'
    ");

    echo '
    <script>
        alert("Data berhasil dihapus");
        window.location.href="keluar.php";
    </script>
    ';
}




// ================= UPDATE BARANG KELUAR =================
if(isset($_POST['updatebarangkeluar'])){
    
    $idkeluar = $_POST['idkeluar'];
    $idbarang = $_POST['idbarang'];
    
    $qtybaru = $_POST['qty'];
    $penerima = $_POST['penerima'];
    
    // AMBIL DATA KELUAR LAMA
    $ambilData = mysqli_query($conn,"
    SELECT * FROM keluar
    WHERE idkeluar='$idkeluar'
    ");
    
    $dataLama = mysqli_fetch_array($ambilData);
    
    $qtylama = $dataLama['qty'];
    
    // AMBIL STOK SEKARANG
    $cekstok = mysqli_query($conn,"
        SELECT * FROM stok
        WHERE idbarang='$idbarang'
        ");
        
        $datastok = mysqli_fetch_array($cekstok);
        
        $stoksekarang = $datastok['stok'];
        
        // ================= RESET SISTEM =================
        if(isset($_POST['resetsistem'])){
        
            mysqli_query($conn,"DELETE FROM masuk");
            mysqli_query($conn,"DELETE FROM keluar");
            mysqli_query($conn,"DELETE FROM stok");
        
            mysqli_query($conn,"ALTER TABLE masuk AUTO_INCREMENT = 1");
            mysqli_query($conn,"ALTER TABLE keluar AUTO_INCREMENT = 1");
            mysqli_query($conn,"ALTER TABLE stok AUTO_INCREMENT = 1");
        
            echo '
            <script>
                alert("Sistem berhasil direset");
                window.location.href="index.php";
            </script>
            ';
        }
        /*
        LOGIKA:

        stok sekarang + qty lama
        lalu dikurangi qty baru
    */

    $stokfinal = ($stoksekarang + $qtylama) - $qtybaru;

    // VALIDASI
    if($stokfinal < 0){

        echo '
        <script>
            alert("Stok tidak mencukupi");
            window.location.href="keluar.php";
        </script>
        ';

    } else {

        // UPDATE TABEL KELUAR
        $updatekeluar = mysqli_query($conn,"
            UPDATE keluar SET
            qty='$qtybaru',
            penerima='$penerima'
            WHERE idkeluar='$idkeluar'
        ");

        // UPDATE STOK
        $updatestok = mysqli_query($conn,"
            UPDATE stok SET
            stok='$stokfinal'
            WHERE idbarang='$idbarang'
        ");

        if($updatekeluar && $updatestok){

            echo '
            <script>
                alert("Data barang keluar berhasil diupdate");
                window.location.href="keluar.php";
            </script>
            ';

        } else {

            echo '
            <script>
                alert("Gagal update data");
                window.location.href="keluar.php";
            </script>
            ';
        }
    }
}






?>