<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Kelola Alat</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background-color: #f5f5f5;
    }

    header {
      background-color: #9acff3;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav {
      background-color: #9acff3;
      padding: 10px;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
    }

    nav a:hover {
      color: #2ecc71;
    }

    main {
      padding: 30px;
      max-width: 1000px;
      margin: 0 auto;
    }

    h2 {
      text-align: center;
      color: #9acff3;
    }

    .form-container {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .form-container form {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
    }

    .form-container input {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 250px;
    }

    .form-container button {
      background-color: #3498db;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.2s;
    }

    .form-container button:hover {
      background-color: #9acff3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #9acff3;
      color: white;
    }

    td img {
      width: 80px;
      border-radius: 6px;
    }

    .btn {
      border: none;
      border-radius: 5px;
      padding: 6px 12px;
      color: white;
      cursor: pointer;
      font-weight: bold;
    }

    .btn.edit {
      background-color: #3498db;
    }

    .btn.hapus {
      background-color: #e74c3c;
    }

    .btn:hover {
      opacity: 0.85;
    }
  </style>
</head>
<body>

  <header>
    <h1>Panel Admin - Kelola Alat Outdoor</h1>
  </header>

  <nav>
    <a href="admin.php">Dashboard</a>
    <a href="kelola alat.php">Kelola Alat</a>
    <a href="pemesanan.php">Pemesanan</a>
    <a href="#">Logout</a>
  </nav>

  <main>
    <h2>Kelola Daftar Alat</h2>

    <div class="form-container">
      <form id="formAlat">
        <input type="text" id="nama" placeholder="Nama Alat" required>
        <input type="text" id="deskripsi" placeholder="Deskripsi Alat" required>
        <input type="text" id="gambar" placeholder="Link Gambar (opsional)">
        <button type="submit">+ Tambah Alat</button>
      </form>
    </div>

    <table id="tabelAlat">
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
          <td>Tenda 4 orang tahan hujan</td>
          <td><img src="poto/Tenda Consina Magnum 4.jpeg" alt="Tenda Magnum"></td>
          <td>
            <button class="btn edit">Edit</button>
            <button class="btn hapus">Hapus</button>
          </td>
        </tr>
      </tbody>
    </table>
  </main>

  <script>
    const form = document.getElementById('formAlat');
    const tabel = document.querySelector('#tabelAlat tbody');
    let no = 2; // nomor urut awal

    // Tambah alat baru
    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const nama = document.getElementById('nama').value;
      const deskripsi = document.getElementById('deskripsi').value;
      const gambar = document.getElementById('gambar').value || 'https://via.placeholder.com/80';

      const baris = tabel.insertRow();
      baris.innerHTML = `
        <td>${no++}</td>
        <td>${nama}</td>
        <td>${deskripsi}</td>
        <td><img src="${gambar}" alt="${nama}"></td>
        <td>
          <button class="btn edit">Edit</button>
          <button class="btn hapus">Hapus</button>
        </td>
      `;

      form.reset();
    });

    // Aksi Edit dan Hapus
    tabel.addEventListener('click', (e) => {
      if (e.target.classList.contains('hapus')) {
        e.target.closest('tr').remove();
      }

      if (e.target.classList.contains('edit')) {
        const row = e.target.closest('tr');
        const namaBaru = prompt('Edit Nama Alat:', row.cells[1].textContent);
        const deskBaru = prompt('Edit Deskripsi:', row.cells[2].textContent);

        if (namaBaru && deskBaru) {
          row.cells[1].textContent = namaBaru;
          row.cells[2].textContent = deskBaru;
        }
      }
    });
  </script>

</body>
</html>

