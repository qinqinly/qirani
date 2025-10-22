<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya - QIMONTAINTOOLS</title>
  <link rel="stylesheet" href="style-pesanan.css">
</head>
<style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background-color: #f7f9fa;
  color: #333;
}

/* Navbar */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #9acff9;
  padding: 15px 60px;
  color: white;
}

.logo {
  font-size: 1.5em;
  font-weight: bold;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 25px;
}

.nav-links a {
  color: white;
  text-decoration: none;
  transition: 0.3s;
}

.nav-links a:hover,
.nav-links a.active {
  color: #ffcc00;
}

/* Header Section */
.header-section {
  text-align: center;
  padding: 50px 20px 30px;
  background-color: #e0f2f1;
}

.header-section h2 {
  color: #9acff9;
  margin-bottom: 10px;
}

/* Daftar Pesanan */
.order-list {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 25px;
  padding: 40px 20px;
}

.order-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: white;
  width: 90%;
  max-width: 900px;
  border-radius: 15px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  padding: 20px;
  transition: 0.3s;
}

.order-card:hover {
  transform: translateY(-4px);
}

.order-card img {
  width: 120px;
  height: 100px;
  object-fit: cover;
  border-radius: 10px;
}

.order-info {
  flex: 1;
  margin-left: 20px;
}

.order-info h3 {
  color: #004d40;
  margin-bottom: 8px;
}

.status {
  padding: 5px 10px;
  border-radius: 8px;
  font-weight: 600;
  color: white;
  font-size: 0.85em;
}

.status-proses { background-color: #0288d1; }
.status-menunggu { background-color: #61b8e0ff; }
.status-selesai { background-color: #80afdbff; }

/* Tombol */
.order-actions {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

button {
  border: none;
  padding: 8px 15px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}

.btn-detail {
  background-color: #004d40;
  color: white;
}

.btn-detail:hover {
  background-color: #00695c;
}

.btn-cancel {
  background-color: #e53935;
  color: white;
}

.btn-cancel:hover {
  background-color: #c62828;
}

.btn-review {
  background-color: #ffcc00;
}

.btn-review:hover {
  background-color: #e6b800;
}

.btn-pay {
  background-color: #43a047;
  color: white;
}

.btn-pay:hover {
  background-color: #388e3c;
}

/* Footer */
footer {
  text-align: center;
  padding: 20px;
  background-color: #9acff9;
  color: white;
  font-size: 0.9em;
}
</style>

<body>
  <!-- Navigasi -->
  <header>
    <nav class="navbar">
      <h1 class="logo">QIMONTAINTOOLS</h1>
      <ul class="nav-links">
        <li><a href="index.php#beranda">Beranda</a></li>
        <li><a href="index.php#title">Daftar Alat</a></li>
        <li><a href="index.php#Tentang">Tentang Kami</a></li>
        <li><a href="index.php#hubungi-kami">Kontak</a></li>
        <li><a href="pesanan.html" class="active">Pesanan Saya</a></li>
      </ul>
    </nav>
  </header>

  <!-- Judul Halaman -->
  <section class="header-section">
    <h2>Pesanan Saya</h2>
    <p>Berikut daftar pesanan alat outdoor Anda.</p>
  </section>

  <!-- Daftar Pesanan -->
  <section class="order-list">
    <div class="order-card">
      <img src="poto/Tenda Consina Magnum 4.jpeg" alt="Tenda Consina Magnum">
      <div class="order-info">
        <h3>Tenda Consina Magnum</h3>
        <p><strong>Tanggal Sewa:</strong> 20 Okt 2025 - 22 Okt 2025</p>
        <p><strong>Status:</strong> <span class="status status-proses">Diproses</span></p>
      </div>
      <div class="order-actions">
        <button class="btn-detail">Lihat Detail</button>
        <button class="btn-cancel">Batalkan</button>
      </div>
    </div>

    <div class="order-card">
      <img src="poto/jaket treaking.jpeg" alt="Jaket treaking Hangat">
      <div class="order-info">
        <h3>Jaket treaking Hangat</h3>
        <p><strong>Tanggal Sewa:</strong> 12 Okt 2025 - 14 Okt 2025</p>
        <p><strong>Status:</strong> <span class="status status-selesai">Selesai</span></p>
      </div>
      <div class="order-actions">
        <button class="btn-detail">Lihat Detail</button>
        <button class="btn-review">Beri Ulasan</button>
      </div>
    </div>

    <div class="order-card">
      <img src="poto/Carrier Consina.jpeg" alt="Carrier Consina">
      <div class="order-info">
        <h3>Carrier Consina</h3>
        <p><strong>Tanggal Sewa:</strong> 25 Okt 2025 - 27 Okt 2025</p>
        <p><strong>Status:</strong> <span class="status status-menunggu">Menunggu Pembayaran</span></p>
      </div>
      <div class="order-actions">
        <button class="btn-pay">Bayar Sekarang</button>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 QIMONTAINTOOLS. Semua hak dilindungi.</p>
  </footer>
</body>
</html>
