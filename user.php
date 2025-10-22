<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User - QIMONTAINTOOLS</title>
  <link rel="stylesheet" href="style-user.css">
</head>
<style>
    body {
  font-family: Arial, sans-serif;
  margin: 0;
  background-color: #ecf0f1;
}

header {
  background-color: #9acff3;
  color: white;
  text-align: center;
  padding: 20px;
}

nav {
  background-color: #9acff3;
}

nav ul {
  display: flex;
  justify-content: center;
  gap: 30px;
  list-style: none;
  margin: 0;
  padding: 10px 0;
}

nav ul li a {
  color: white;
  text-decoration: none;
  font-weight: bold;
}

nav ul li a:hover {
  color: #2ecc71;
}

main {
  padding: 30px;
}

.daftar-alat {
  text-align: center;
}

.alat-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
  margin-top: 20px;
}

.alat-card {
  background: white;
  width: 250px;
  border-radius: 10px;
  box-shadow: 0 3px 6px rgba(159, 217, 255, 0.77);
  padding: 15px;
  text-align: center;
}

.alat-card img {
  width: 100%;
  height: 180px;
  border-radius: 10px;
  object-fit: cover;
}

.btn.pesan {
  background-color: #9acff3;
  color: white;
  border: none;
  border-radius: 5px;
  padding: 8px 12px;
  cursor: pointer;
  margin-top: 10px;
}

.btn.pesan:hover {
  background-color: #9acff3;
}
</style>

<body>
  <header>
    <h1>Selamat Datang di QIMONTAINTOOLS</h1>
  </header>

  <nav>
    <ul>
      <li><a href="#">Beranda</a></li>
      <li><a href="index.php#title">Daftar Alat</a></li>
      <li><a href="pesanan.php">Pesanan Saya</a></li>
      <li><a href="#">Logout</a></li>
    </ul>
  </nav>

  <main>
    <section class="daftar-alat">
      <h2>Daftar Alat Camping</h2>
      <div class="alat-container">
        <div class="alat-card">
          <img src="poto/Tenda Consina Magnum 4.jpeg" alt="Tenda Magnum">
          <h4>Tenda Magnum</h4>
          <p>Tenda kapasitas 4 orang, tahan air dan angin.</p>
          <button class="btn pesan">Pesan</button>
        </div>

        <div class="alat-card">
          <img src="poto/Carrier Consina.jpeg" alt="Carrier Consina">
          <h4>Carrier Consina</h4>
          <p>Ransel 45L untuk pendakian jarak jauh.</p>
          <button class="btn pesan">Pesan</button>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
