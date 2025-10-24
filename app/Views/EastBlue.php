<?= $this->extend("layout/template"); ?>

<?= $this->section("content"); ?>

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

    .jumbotron {
      background: url no-repeat center center;
      background-size: cover;
      color: white;
      padding: 150px 0;
      text-align: center;
    }

    .jumbotron h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .jumbotron p {
      font-size: 1.2rem;
    }

    .card-deck .card {
      margin: 15px;
    }

    .carousel-container {
      max-width: 900px;
      margin: 0 auto;
      margin-top: 0 !important;
      margin-bottom: 0;
    }

    .carousel-item img {
      width: 100%;
      height: auto;
      object-fit: cover;
      max-height: 500px;
    }

    .carousel-caption {
      background: rgba(255, 255, 255, 0.7);
      border-radius: 10px;
      padding: 10px;
    }

    .carousel-caption h5,
    .carousel-caption p {
      color: #000;
    }

    .footer {
      background-color: #343a40;
      color: white;
      padding: 20px 0;
      text-align: center;
    }

    .h5 {
      font-weight: bold;
    }
  </style>
</head>

 
  <div class="jumbotron">
    <h1>East Blue - The Beginning of Adventure</h1>
    <p>East Blue je místem, kde vše začalo. To je domov pro mnoho legendárních postav a nezapomenutelných momentů!</p>
  </div>

  <div class="carousel-container mt-0 mb-5">
    <div id="eastBlueCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        
        <div class="carousel-item active">
          <img src="images/romancedown.webp" class="d-block w-100" alt="Romance Dawn">
          <div class="carousel-caption d-md-block">
            <h5>Romance Dawn</h5>
            <p>Místo, kde začal příběh Luffyho a jeho touha stát se Králem pirátů. Kde se setkal s prvními spojenci.</p>
          </div>
        </div>

        
        <div class="carousel-item">
          <img src="images/loguetown.webp" class="d-block w-100" alt="Loguetown">
          <div class="carousel-caption d-md-block">
            <h5>Loguetown</h5>
            <p>Slavné město, kde byla popravena Gol D. Roger, a kde Luffy učinil první krok na své cestě za pokladem.</p>
          </div>
        </div>

      
        <div class="carousel-item">
          <img src="images/arlongpark.webp" class="d-block w-100" alt="Arlong Park">
          <div class="carousel-caption d-md-block">
            <h5>Arlong Park</h5>
            <p>Místo, kde Luffy a jeho posádka bojovali proti Arlongovi, tyranskému kapitánovi ryb.</p>
          </div>
        </div>

      
        <div class="carousel-item">
          <img src="images/arabasta.webp" class="d-block w-100" alt="Alabasta">
          <div class="carousel-caption d-md-block">
            <h5>Alabasta</h5>
            <p>Království, které bylo zasaženo občanskou válkou. Luffy zde bojoval s Crocodilem a přinesl mír.</p>
          </div>
        </div>

     
      <button class="carousel-control-prev" type="button" data-bs-target="#eastBlueCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#eastBlueCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>


  <div class="container my-5">
    <h2 class="text-center">Známé postavy z East Blue</h2>
    <div class="card-deck">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Monkey D. Luffy</h5>
          <p class="card-text">Hlavní postava One Piece která sní o tom stát se Králem pirátů.</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Roronoa Zoro</h5>
          <p class="card-text">Šermíř a jeden z nejlepších bojovníků Straw Hat Pirates, známý svou schopností používat tři meče.</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Nami</h5>
          <p class="card-text">Skvělá navigátorka, která sní o mapování celého světa. Je to důležitá členka Straw Hat Pirates.</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Usopp</h5>
          <p class="card-text">Těžce zranitelný, ale velmi chytrý a kreativní odstřelovač, který se postupně stává silnějším.</p>
        </div>
      </div>
    </div>
  </div>



<?= $this->endSection(); ?>