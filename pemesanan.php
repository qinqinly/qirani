<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | Kelola Pemesanan - QIMONTAINTOOLS</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<style>
    
body {
  font-family: Arial, sans-serif;
  margin: 0;
  background: #f5f5f5;
}

header {
  background: #9acff3;
  color: white;
  padding: 15px;
  text-align: center;
}

nav {
  background: #9acff3;
}

nav ul {
  margin: 0;
  padding: 0;
  display: flex;
  list-style: none;
  justify-content: center;
}

nav ul li {
  margin: 0 10px;
}

nav ul li a {
  color: white;
  padding: 10px 15px;
  display: block;
  text-decoration: none;
}

nav ul li a:hover,
nav ul li a.active {
  background: #647FBC;
  border-radius: 5px;
}

main {
  padding: 20px;
}

h2 {
  text-align: center;
  margin-bottom: 20px;
}


table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

th, td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

th {
  background: #647FBC;
  color: white;
}


.btn {
  padding: 5px 10px;
  border: none;
  border-radius: 5px;
  color: white;
  cursor: pointer;
}

.btn.setuju {
  background: #27ae60;
}

.btn.tolak {
  background: #e67e22;
}

.btn.hapus {
  background: #e74c3c;
}

.btn:hover {
  opacity: 0.9;
}


.status {
  padding: 5px 10px;
  border-radius: 5px;
  color: white;
  font-weight: bold;
}

.status.pending {
  background: #9acff9;
}

.status.disetujui {
  background: #2ecc71;
}

.status.ditolak {
  background: #e74c3c;
}
</style>
<body>
  <header>
    <h1>Panel Admin QIMONTAINTOOLS</h1>
  </header>
  <nav>
    <ul>
      <li><a href="admin.php">Dashboard</a></li>
      <li><a href="kelola alat.php">Kelola Alat</a></li>
      <li><a href="pemesanan.php" class="active">Kelola Pemesanan</a></li>
      <li><a href="#">Logout</a></li>
    </ul>
  </nav>

  <main>
    <section class="pemesanan">
      <h2>Daftar Pemesanan</h2>
      <table id="tabelPemesanan">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pemesan</th>
            <th>Nama Alat</th>
            <th>Tanggal Sewa</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>zein zainatun</td>
            <td>Tenda Magnum 4</td>
            <td>2025-10-10</td>
            <td>2025-10-12</td>
            <td><span class="status pending">Menunggu</span></td>
            <td>
              <button class="btn setuju">Setujui</button>
              <button class="btn tolak">Tolak</button>
              <button class="btn hapus">Hapus</button>
            </td>
          </tr>

          <tr>
            <td>2</td>
            <td>Sinta Dewi</td>
            <td>Carrier Consina 50L</td>
            <td>2025-10-11</td>
            <td>2025-10-14</td>
            <td><span class="status pending">Menunggu</span></td>
            <td>
              <button class="btn setuju">Setujui</button>
              <button class="btn tolak">Tolak</button>
              <button class="btn hapus">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
