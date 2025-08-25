<?php
session_start();

// Pastikan array session 'daftar_siswa' sudah ada
if (!isset($_SESSION['daftar_siswa'])) {
    $_SESSION['daftar_siswa'] = [];
}

// Cek apakah form sudah disubmit
if (isset($_POST['submit_data'])) {
    // Ambil data dari form
    $nama  = htmlspecialchars($_POST['nama']);
    $kelas = htmlspecialchars($_POST['kelas']);
    $umur  = (int) $_POST['umur'];

    // Buat data siswa baru dalam bentuk associative array
    $siswaBaru = [
        "nama"  => $nama,
        "kelas" => $kelas,
        "umur"  => $umur
    ];

    // Tambahkan data siswa baru ke session
    array_push($_SESSION['daftar_siswa'], $siswaBaru);

    // Pesan sukses
    $pesan = "Data siswa <b>$nama</b> berhasil ditambahkan!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Pendataan Siswa</title>
 <style>
 body {
   font-family: Arial, sans-serif;
   display: flex;
   flex-direction: column;
   align-items: center;
   min-height: 90vh;
   background-color: #f4f4f4;
   padding: 20px;
 }
 .container {
   background-color: #fff;
   padding: 30px;
   border-radius: 8px;
   box-shadow: 0 2px 10px rgba(0,0,0,0.1);
   width: 100%;
   max-width: 500px;
   margin-bottom: 20px;
 }
 h2 {
   text-align: center;
   color: #333;
   margin-bottom: 25px;
 }
 label {
   display: block;
   margin-bottom: 8px;
   font-weight: bold;
   color: #555;
 }
 input[type="text"],
 input[type="number"],
 select {
   width: calc(100% - 22px);
   padding: 10px;
   margin-bottom: 15px;
   border: 1px solid #ddd;
   border-radius: 5px;
   font-size: 1em;
 }
 button {
   width: 100%;
   padding: 12px;
   background-color: #28a745;
   color: white;
   border: none;
   border-radius: 5px;
   font-size: 1.1em;
   cursor: pointer;
   transition: background-color 0.3s ease;
 }
 button:hover {
   background-color: #218838;
 }
 .data-display {
   background-color: #e9ecef;
   padding: 25px;
   border-radius: 8px;
   box-shadow: 0 2px 10px rgba(0,0,0,0.05);
   width: 100%;
   max-width: 600px;
 }
 table {
   width: 100%;
   border-collapse: collapse;
   margin-top: 15px;
 }
 th, td {
   border: 1px solid #ccc;
   padding: 10px;
   text-align: left;
 }
 th {
   background-color: #007bff;
   color: white;
 }
 tr:nth-child(even) {
   background-color: #f8f9fa;
 }
 .message {
   text-align: center;
   color: green;
   margin-top: 15px;
   font-weight: bold;
 }
 </style>
</head>
<body>
 <div class="container">
   <h2>Form Input Data Siswa</h2>
   <form action="" method="post">
     <label for="nama">Nama Lengkap:</label>
     <input type="text" id="nama" name="nama" required>

     <label for="kelas">Kelas:</label>
     <select id="kelas" name="kelas" required>
       <option value="">-- Pilih Kelas --</option>
       <option value="XI RPL 1">XI RPL 1</option>
       <option value="XI RPL 2">XI RPL 2</option>
       <option value="XI RPL 3">XI RPL 3</option>
     </select>

     <label for="umur">Umur:</label>
     <input type="number" id="umur" name="umur" min="15" max="20" required>

     <button type="submit" name="submit_data">Tambah Siswa</button>
   </form>

   <?php if (isset($pesan)) : ?>
     <p class="message"><?= $pesan; ?></p>
   <?php endif; ?>
 </div>

 <div class="data-display">
   <h2>Daftar Siswa</h2>
   <?php if (!empty($_SESSION['daftar_siswa'])) : ?>
     <table>
       <thead>
         <tr>
           <th>No.</th>
           <th>Nama</th>
           <th>Kelas</th>
           <th>Umur</th>
         </tr>
       </thead>
       <tbody>
         <?php $nomor = 1; ?>
         <?php foreach ($_SESSION['daftar_siswa'] as $data) : ?>
           <tr>
             <td><?= $nomor++; ?></td>
             <td><?= $data['nama']; ?></td>
             <td><?= $data['kelas']; ?></td>
             <td><?= $data['umur']; ?></td>
           </tr>
         <?php endforeach; ?>
       </tbody>
     </table>
   <?php else : ?>
     <p class="message">Belum ada data siswa. Silakan tambahkan!</p>
   <?php endif; ?>
 </div>
</body>
</html>
