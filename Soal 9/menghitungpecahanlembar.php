<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menghitung Pecahan Lembar Uang</title>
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
    <h2>Hitung Pecahan Lembar Uang</h2>
    <form method="POST" action="">
      <div class="form-group">
        <label for="uang">Masukkan Jumlah Uang:</label>
        <input type="number" id="uang" name="uang" placeholder="Contoh: 140500" required>
      </div>
      <button type="submit" class="btn-submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $uang = intval($_POST['uang']);
      
      // Fungsi untuk menghitung pecahan uang
      function hitung_pecahan_lembar($uang) {
        $pecahan = array(100000, 50000, 20000, 10000, 5000, 2000, 1000, 500, 100);
        $lembar = array();
        foreach ($pecahan as $nilai) {
          $jumlah_lembar = floor($uang / $nilai);
          if ($jumlah_lembar > 0) {
            $lembar[] = "Rp. " . number_format($nilai, 0, ',', '.') . " : " . $jumlah_lembar;
            $uang -= $jumlah_lembar * $nilai;
          }
        }
        return $lembar;
      }

      // Hitung pecahan lembar
      $lembar = hitung_pecahan_lembar($uang);

      // Tampilkan hasil
      echo "<div class='hasil'>";
      echo "<p><b>Uang</b> : Rp. " . number_format($uang, 0, ',', '.') . ".</p>";
      echo "<p><b>Lembar Rupiah</b> :</p>";
      foreach ($lembar as $lembaran) {
        echo "<p>" . $lembaran . "</p>";
      }
      echo "</div>";
    }
    ?>
    
  </div>
</body>
</html>
