<?= $this->extend("layout/template"); ?>

<?= $this->section("content"); ?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>One Piece - Dabéři</title>
  <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="node_modules/bootswatch/dist/slate/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons/css/flag-icons.min.css">
  <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .navbar-brand {
      font-family: 'Arial', sans-serif;
      font-size: 30px;
      font-weight: bold;
      color: #f8f9fa;
      letter-spacing: 2px;
    }
    .navbar-brand:hover {
      color: #f39c12;
    }

    table th:nth-child(1), table td:nth-child(1) { width: 25%; }
    table th:nth-child(2), table td:nth-child(2) { width: 25%; }
    table th:nth-child(3), table td:nth-child(3) { width: 20%; }
    table th:nth-child(4), table td:nth-child(4) { width: 30%; }
  </style>
</head>
<body>

  <div class="container mt-5">
    <h1 class="text-center mb-4">Dabéři One Piece</h1>
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>Jméno dabéra</th>
            <th>Postava</th>
            <th>Země</th>
            <th>Dabuje od</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Mayumi Tanaka</td>
            <td>Monkey D. Luffy</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>1999</td>
          </tr>
          <tr>
            <td>Kazuya Nakai</td>
            <td>Roronoa Zoro</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>1999</td>
          </tr>
          <tr>
            <td>Akemi Okamura</td>
            <td>Nami</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>1999</td>
          </tr>
          <tr>
            <td>Kappei Yamaguchi</td>
            <td>Usopp</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>1999</td>
          </tr>
          <tr>
            <td>Hiroaki Hirata</td>
            <td>Sanji</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>1999</td>
          </tr>
          <tr>
            <td>Ikue Ōtani</td>
            <td>Tony Tony Chopper</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>2001</td>
          </tr>
          <tr>
            <td>Yuriko Yamaguchi</td>
            <td>Nico Robin</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>2001</td>
          </tr>
          <tr>
            <td>Kazuki Yao</td>
            <td>Franky</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>2005</td>
          </tr>
          <tr>
            <td>Chō</td>
            <td>Brook</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>2006</td>
          </tr>
          <tr>
            <td>Daisuke Gōri → Katsuhisa Hōki</td>
            <td>Jinbe</td>
            <td><span class="fi fi-jp"></span> Japonsko</td>
            <td>2009</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>


<?= $this->endSection(); ?>