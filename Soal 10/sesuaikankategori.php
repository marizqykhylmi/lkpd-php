<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hitung Kategori Usia</title>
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
    .form-group textarea {
      width: 100%;
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      resize: none;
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
    <h2>Hitung Kategori Usia</h2>
    <form method="POST" action="">
      <div class="form-group">
        <label for="data">Masukkan Daftar Usia (Pisahkan dengan Koma):</label>
        <textarea id="data" name="data" rows="4" placeholder="Contoh: 12, 15, 17, 20, 25" required></textarea>
      </div>
      <button type="submit" class="btn-submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $input = $_POST['data'];
      
      // Memisahkan input menjadi array
      $data = array_map('intval', explode(',', $input));

      // Menampilkan daftar usia
      echo "<p class='hasil'><b>List Usia</b> : " . implode(', ', $data) . "</p>";

      // Menghitung jumlah kategori
      $dewasa = 0;
      $anak = 0;

      foreach ($data as $usia) {
        if ($usia >= 17) {
          $dewasa++;
        } else {
          $anak++;
        }
      }

      // Menampilkan hasil
      echo "<p class='hasil'><b>Jumlah Kategori Dewasa</b> : $dewasa</p>";
      echo "<p class='hasil'><b>Jumlah Kategori Anak-anak</b> : $anak</p>";
    }
    ?>
    
  </div>
</body>
</html>
