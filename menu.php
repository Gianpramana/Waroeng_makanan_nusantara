
<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Waroeng Makanan Nusantara</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Waroeng Makanan Nusantara</h1>
    SILAHKAN PILIH MAKANAN YANG ANDA SUKA
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="tentang.php">Tentang</a>
</nav>

<section class="container">
    <h2>Daftar Menu</h2>

    <div class="products">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM produk");

        while($data = mysqli_fetch_array($query)) {
        ?>
            <div class="product-card">
                <img src="gambar/<?php echo $data['gambar']; ?>" alt="">
                <h3><?php echo $data['nama_produk']; ?></h3>
                <p><?php echo $data['deskripsi']; ?></p>
                <div class="price">Rp<?php echo number_format($data['harga']); ?></div>
                <button onclick="bukaPembayaran('<?php echo $data['nama_produk']; ?>', '<?php echo number_format($data['harga']); ?>')">
                Pesan
                </button>
            </div>
        <?php
        }
        ?>
    </div>
</section>

<footer>
    <p>© 2026 Waroeng Makanan Nusantara</p>
</footer>
<div id="modalBayar" class="modal">
    <div class="modal-content">
        <span class="close" onclick="tutupModal()">&times;</span>
        <h2 style="color: #d35400;">Metode Pembayaran</h2>
        <p>Pesanan: <strong id="namaProduk"></strong></p>
        <p>Total: <strong class="price" id="hargaProduk"></strong></p>
        <hr>
        
        <div class="metode-list">
            <div class="metode-item" onclick="prosesSelesai('Transfer Bank')">
                <span>🏦</span> Transfer Bank (BCA/Mandiri)
            </div>
            <div class="metode-item" onclick="prosesSelesai('E-Wallet')">
                <span>📱</span> QRIS (GoPay, OVO, Dana)
            </div>
            <div class="metode-item" onclick="prosesSelesai('COD')">
                <span>🚚</span> Bayar di Tempat (COD)
            </div>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById("modalBayar");
    const namaTxt = document.getElementById("namaProduk");
    const hargaTxt = document.getElementById("hargaProduk");

    function bukaPembayaran(nama, harga) {
        namaTxt.innerText = nama;
        hargaTxt.innerText = "Rp " + harga;
        modal.style.display = "block";
    }

    function tutupModal() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            tutupModal();
        }
    }

    function prosesSelesai(metode) {
        alert("Pesanan " + namaTxt.innerText + " berhasil dipesan menggunakan " + metode + "!");
        tutupModal();
    }
</script>

</body>
</html>