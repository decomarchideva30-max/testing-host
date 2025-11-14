<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Kue Balok</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<nav>
  <ul>
    <li><a href="#beranda" onclick="showPage('beranda')" class="nav-link active">🏠 Beranda</a></li>
    <li><a href="#menu" onclick="showPage('menu')" class="nav-link">🍰 Menu Kue</a></li>
    <li><a href="#pembayaran" onclick="showPage('pembayaran')" class="nav-link">💳 Pembayaran</a></li>

  </ul>
</nav>
<body>
<div id="pembayaran" class="page">
  <div class="payment-card">
    <h2 style="color: #8B4513; margin-bottom: 20px;">Ringkasan Pesanan</h2>
    <div class="order-summary" id="orderSummary"></div>
    
    <form action="kue_balok/pages/kue_balokkkk/index.html/proses_pembayaran.php" method="POST">
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama Anda" required>
      </div>

      <div class="form-group">
        <label>Alamat Pengiriman</label>
        <select name="alamat" required>
          <option value="">Pilih Kecamatan</option>
          <option value="lokasi1">Bukit Kecil</option>
          <option value="lokasi2">Ilir Barat I</option>
          <option value="Ilir Barat II">Ilir Barat II</option>
          <option value="Ilir Timur I">Ilir Timur I</option>
          <option value="Ilir Timur II">Ilir Timur II</option>
          <option value="Alang-Alang Lebar">Alang-Alang Lebar</option>
        </select>
      </div>

      <div class="form-group">
        <label>Nomor Telepon</label>
        <input type="tel" name="telepon" placeholder="08xx xxxx xxxx" required>
      </div>

      <div class="form-group">
        <label>Metode Pembayaran</label>
        <select name="metode" required>
          <option value="">Pilih Metode Pembayaran</option>
          <option value="Transfer Bank">Transfer Bank</option>
          <option value="Cash on Delivery">Cash on Delivery (COD)</option>
          <option value="E-Wallet">E-Wallet</option>
        </select>
      </div>

      <button type="submit" class="pay-btn" >Bayar Sekarang</button>
    </form>
  </div>
</div>
</body>
</html>