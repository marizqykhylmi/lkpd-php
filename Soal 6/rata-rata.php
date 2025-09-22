<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rata-Rata | HTML | PHP | CSS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      text-align: center;
    }

    .container {
      max-width: 500px;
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
      box-sizing: border-box;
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
    <h2>Hitung Rata-Rata Nilai</h2>
    <form method="POST" action="">
      <div class="form-group">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>
      </div>
      <div class="form-group">
        <label for="nilai">Nilai (pisahkan dengan koma):</label>
        <input type="text" id="nilai" name="nilai" placeholder="Contoh: 80,78,82" required>
      </div>
      <button type="submit" class="btn-submit">Hitung Rata-Rata</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nama = htmlspecialchars($_POST['nama']);
      $nilaiInput = htmlspecialchars($_POST['nilai']);
      
      // Konversi string nilai menjadi array
      $nilaiArray = array_map('trim', explode(',', $nilaiInput));
      
      // Validasi apakah input adalah angka
      $valid = true;
      foreach ($nilaiArray as $nilai) {
        if (!is_numeric($nilai)) {
          $valid = false;
          break;
        }
      }

      if ($valid) {
        // Hitung rata-rata
        $jumlahNilai = array_sum($nilaiArray);
        $rataRata = $jumlahNilai / count($nilaiArray);
        echo "<p class='hasil'><b>Rata-rata nilai</b> <span class='biru'>$nama</span> <b>adalah</b> <span class='biru'>" . number_format($rataRata, 2) . "</span></p>";
      } else {
        echo "<p class='hasil' style='color: red;'><b>Harap masukkan nilai berupa angka yang valid!</b></p>";
      }
    }
    ?>
  </div>
</body>
</html>
