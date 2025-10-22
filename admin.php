<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - QIMONTAINTOOLS</title>
  <link rel="stylesheet" href="style-admin.css">
</head>
<style>
    body {
  font-family: Arial, sans-serif;
  margin: 0;
  background-color: #f7f7f7;
}

header {
  background-color: #9acff3;
  color: white;
  text-align: center;
  padding: 20px 0;
}

nav {
  background-color: #9acff3;
}

nav ul {
  display: flex;
  list-style: none;
  margin: 0;
  padding: 10px 0;
  justify-content: center;
  gap: 30px;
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

.dashboard {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

h2 {
  margin-bottom: 20px;
  color: #2c3e50;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

th, td {
  padding: 12px;
  border-bottom: 1px solid #ddd;
  text-align: center;
}

.btn {
  padding: 6px 10px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.btn.tambah {
  background-color: #9acff3;
  color: white;
}

.btn.edit {
  background-color: #3498db;
  color: white;
}

.btn.hapus {
  background-color: #e74c3c;
  color: white;
}

.btn:hover {
  opacity: 0.8;
}
</style>

<body>
  <header>
    <h1>Panel Admin QIMONTAINTOOLS</h1>
  </header>

  <nav>
    <ul>
      <li><a href="#">Dashboard</a></li>
      <li><a href="kelola alat.php">Kelola Alat</a></li>
      <li><a href="pemesanan.php">Pemesanan</a></li>
      <li><a href="#">Logout</a></li>
    </ul>
  </nav>

  <main>
    <section class="dashboard">
      <h2>Daftar Alat Outdoor</h2>
      <button class="btn tambah">+ Tambah Alat</button>
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Tenda Magnum</td>
            <td>Tenda berkapasitas 4 orang</td>
            <td><img src="poto/Tenda Consina Magnum 4.jpeg" alt="Tenda" width="80"></td>
            <td>
              <button class="btn edit">Edit</button>
              <button class="btn hapus">Hapus</button>
            </td>
          </tr>
          <tr>
            <td>2</td>
            <td>Carrier Consina</td>
            <td>Carrier ukuran 45L</td>
            <td><img src="poto/Carrier Consina.jpeg" alt="Carrier" width="80"></td>
            <td>
              <button class="btn edit">Edit</button>
              <button class="btn hapus">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>