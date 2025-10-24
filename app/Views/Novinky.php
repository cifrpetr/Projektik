<?= $this->extend("layout/template"); ?>

<?= $this->section("content"); ?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Novinky – One Piece Live Action</title>
  <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="node_modules/bootswatch/dist/slate/bootstrap.min.css">
  <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .news-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      grid-gap: 15px;
    }
    .news-main {
      grid-row: span 2;
    }
    .news-card img {
      object-fit: cover;
      height: 100%;
      width: 100%;
      display: block;
    }
    .news-card {
      position: relative;
      color: white;
      border-radius: 8px;
      overflow: hidden;
    }
    .news-card .overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(0,0,0,0.6);
      padding: 10px;
    }
    .overlay h5 {
      margin: 0;
      font-size: 1.1rem;
    }
    .overlay small {
      font-size: 0.8rem;
      color: #ccc;
    }

    @media (max-width: 992px) {
      .news-grid {
        grid-template-columns: 1fr; 
      }
      .news-main {
        grid-row: auto;
      }
    }
    
  </style>
</head>
<body>
 
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand ms-auto" href="index.html">One Piece</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mynavbar">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Domů</a></li>
          <li class="nav-item"><a class="nav-link" href="Postavy.html">Postavy</a></li>
          <li class="nav-item"><a class="nav-link" href="Ovoce.html">Dabéři</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Oceany</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="NorthBlue.html">North Blue</a></li>
              <li><a class="dropdown-item" href="SouthBlue.html">South Blue</a></li>
              <li><a class="dropdown-item" href="EastBlue.html">East Blue</a></li>
              <li><a class="dropdown-item" href="WestBlue.html">West Blue</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link active" href="Novinky.html">Novinky</a></li>
          <li class="nav-item"><a class="nav-link" href="Dalsi.html">Další</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-outline-light me-2" href="login.html">Přihlášení</a></li>
          <li class="nav-item"><a class="btn btn-warning" href="register.html">Registrace</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-4">
    <h2 class="mb-4">Novinky z One Piece Live Action – 2. série</h2>
    <div class="news-grid">
    
      <div class="news-card news-main">
        <img src="images/season2.webp" alt="One Piece Live Action 2">
        <div class="overlay">
          <h5>Druhá řada One Piece má nový trailer, třetí už je oficiálně na cestě</h5>
          <small>9. 8. 2025</small>
        </div>
      </div>

      <div class="news-card">
        <img src="images/loguetownliveaction.webp" alt="Arlong Park">
        <div class="overlay">
          <h5>Loguetown se objeví v nové sérii – první fotky z natáčení</h5>
          <small>2. 9. 2025</small>
        </div>
      </div>

      <div class="news-card">
        <img src="images/wednesday.avif" alt="Zoro herec">
        <div class="overlay">
          <h5>Smíšené názory na herečku Charithra Chandran která hraje postavu Miss Wednesday?</h5>
          <small>28. 8. 2025</small>
        </div>
      </div>

      <div class="news-card">
        <img src="images/characters.jpeg" alt="Nové postavy">
        <div class="overlay">
          <h5>Do 2. série přibydou nové postavy – kdo se objeví?</h5>
          <small>21. 8. 2025</small>
        </div>
      </div>

      <div class="news-card">
        <img src="images/odav2.jpg" alt="Eiichiro Oda">
        <div class="overlay">
          <h5>Eiichiro Oda, tvůrce ONE PIECE, řekl o hercích druhé řady live-action seriálu poté, co se s nimi loni osobně setkal:
            „BYLI ABSOLUTNĚ PERFEKTNÍ VOLBOU!!!“</h5>
          <small>15. 8. 2025</small>
        </div>
      </div>
    </div>
  </div>
</body>
</html>


<?= $this->endSection(); ?>