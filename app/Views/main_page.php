 <?= $this->extend("layout/template"); ?>

 <?= $this->section("content"); ?>

<?php $imagePropeties = [
    "src" => "images/pixelcat.jpg",
    "class" => "img-fluid"
]; ?>
  <title>One Piece - Domů</title>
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

    .carousel-item {
      height: 400px;
    }

    .carousel-item img {
      height: 100%;
      width: 100%;
      object-fit: cover;
    }

    .carousel-text {
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background-color: #0d6efd;
      color: white;
      text-align: left;
    }

    @media (max-width: 767px) {
      .carousel-item > .d-flex {
        flex-direction: column;
      }
      .carousel-text {
        text-align: center;
      }
    }

    .carousel-indicators {
      position: relative;
      margin-top: 20px;
    }
    .carousel-indicators [data-bs-target] {
      background-color: #f39c12;
    }
  </style>

  <div class="container mt-4">
    <div class="row">
      <div class="col-md-8 offset-md-2 text-center">
        <h1>Vítej na stránce ohledně anime One Piece</h1>
        <p>One Piece je slavné japonské anime a manga kde hlavní postavou je Monkey D. Luffy a jeho posádka, kteří se vydávají na cestu za legendárním pokladem One Piece.</p>
      </div>
    </div>

    <div id="onePieceCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
      <div class="carousel-inner">

        <div class="carousel-item active">
          <div class="d-flex w-100">
            <div class="w-50">
              <img src="images/luffy.jpg" alt="Luffy">
            </div>
            <div class="w-50 carousel-text">
              <div>
                <h5>Monkey D. Luffy</h5>
                <p>Kapitán Straw Hat pirátů</p>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <div class="d-flex w-100">
            <div class="w-50">
              <img src="images/crew.jpg" alt="Posádka">
            </div>
            <div class="w-50 carousel-text">
              <div>
                <h5>Straw Hat Crew</h5>
                <p>Posádka má 10 členů (na fotce není Jimbei)</p>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <div class="d-flex w-100">
            <div class="w-50">
              <img src="images/goingmerry.jpg" alt="Going Merry">
            </div>
            <div class="w-50 carousel-text">
              <div>
                <h5>Going Merry</h5>
                <p>První loď Straw Hat posádky</p>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <div class="d-flex w-100">
            <div class="w-50">
              <img src="images/grandline.jpg" alt="Grand Line">
            </div>
            <div class="w-50 carousel-text">
              <div>
                <h5>Grand Line</h5>
                <p>Moře, ve kterém se odehrává velká část děje</p>
              </div>
            </div>
          </div>
        </div>

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#onePieceCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#onePieceCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

   
      <div class="text-center">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#onePieceCarousel" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#onePieceCarousel" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#onePieceCarousel" data-bs-slide-to="2"></button>
          <button type="button" data-bs-target="#onePieceCarousel" data-bs-slide-to="3"></button>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-light text-center p-3 mt-5">
    © 2025 Petr Cifr – One Piece web
  </footer>


 <?= $this->endSection(); ?>