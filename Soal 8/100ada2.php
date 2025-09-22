<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cari Angka | HTML | PHP | CSS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      text-align: center;
      padding: 20px;
    }
    .container {
      max-width: 600px;
      margin: 20px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      font-size: 16px;
      margin-bottom: 5px;
    }
    .form-group input {
      width: 100%;
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .btn-submit {
      padding: 10px 20px;
      font-size: 16px;
      background-color: #337ab7;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .btn-submit:hover {
      background-color: #286090;
    }
    .hasil {
      font-size: 18px;
      color: #333;
      margin-top: 20px;
    }
    .hasil b {
      color: #337ab7;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Cari Angka dalam Array</h2>
    <form method="POST" action="">
      <div class="form-group">
        <label for="array">Masukkan Angka (Pisahkan dengan koma):</label>
        <input type="text" id="array" name="array" placeholder="Contoh: 80,90,75,100,85,100,66" required>
      </div>
      <div class="form-group">
        <label for="cari">Masukkan Angka yang Dicari:</label>
        <input type="number" id="cari" name="cari" placeholder="Contoh: 100" required>
      </div>
      <button type="submit" class="btn-submit">Cari</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $inputArray = htmlspecialchars($_POST['array']);
      $inputCari = intval($_POST['cari']);

      // Mengubah input array menjadi array PHP
      $data = array_map('intval', explode(',', $inputArray));
      $jumlah_cari = 0;

      // Menghitung jumlah kemunculan angka
      foreach ($data as $nilai) {
        if ($nilai === $inputCari) {
          $jumlah_cari++;
        }
      }

      // Menampilkan hasil
      echo "<p class='hasil'><b>Jumlah angka {$inputCari}</b> = <span>{$jumlah_cari}</span></p>";
    }
    ?>
    
  </div>
</body>
</html>
