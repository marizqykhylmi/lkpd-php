<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perbandingan Nama | HTML | PHP | CSS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      text-align: center;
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
    .underline {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Perbandingan Panjang Nama</h2>
    <form method="POST" action="">
      <div class="form-group">
        <label for="nama1">Nama 1:</label>
        <input type="text" id="nama1" name="nama1" required>
      </div>
      <div class="form-group">
        <label for="nama2">Nama 2:</label>
        <input type="text" id="nama2" name="nama2" required>
      </div>
      <button type="submit" class="btn-submit">Bandingkan</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nama1 = htmlspecialchars($_POST['nama1']);
      $nama2 = htmlspecialchars($_POST['nama2']);

      function bandingkan_nama($nama1, $nama2) {
        $jumlah_karakter_nama1 = strlen($nama1);
        $jumlah_karakter_nama2 = strlen($nama2);

        if ($jumlah_karakter_nama1 > $jumlah_karakter_nama2) {
          $selisih = $jumlah_karakter_nama1 - $jumlah_karakter_nama2;
          echo "<p class='hasil'><span class='underline'>$nama1</span> memiliki jumlah karakter lebih banyak dari <span class='underline'>$nama2</span> : Selisih $selisih karakter</p>";
        } elseif ($jumlah_karakter_nama2 > $jumlah_karakter_nama1) {
          $selisih = $jumlah_karakter_nama2 - $jumlah_karakter_nama1;
          echo "<p class='hasil'><span class='underline'>$nama2</span> memiliki jumlah karakter lebih banyak dari <span class='underline'>$nama1</span> : Selisih $selisih karakter</p>";
        } else {
          echo "<p class='hasil'>Kedua nama memiliki jumlah karakter yang sama</p>";
        }
      }

      bandingkan_nama($nama1, $nama2);
    }
    ?>
  </div>
</body>
</html>
