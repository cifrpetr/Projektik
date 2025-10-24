<?= $this->extend("layout/template"); ?>

<?= $this->section("content"); ?>
  <style>
    html {
      overflow-y: scroll;
    }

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

    .card {
      position: relative;
      overflow: hidden;
    }

    .card-flag {
      position: absolute;
      top: 10px;
      left: 10px;
      font-size: 2rem;
      z-index: 5;
    }

    .card-content {
      display: flex;
      flex-direction: row;
      height: 100%;
    }

    .card-img {
      width: 50%;
      height: 100%;
      object-fit: cover;
    }

    .card-body {
      width: 50%;
      padding: 1rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
  </style>
   
 
  <div class="container mt-5">
    <h1 class="text-center mb-4">Hlavní postavy</h1>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

   
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/luffy-profile.jpg" alt="Luffy" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Monkey D. Luffy</h5>
              <p class="card-text">Kapitán Straw Hat pirátů. Jeho snem je stát se Králem pirátů.</p>
            </div>
          </div>
        </div>
      </div>

     
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/zoro-profile.webp" alt="Zoro" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Roronoa Zoro</h5>
              <p class="card-text">Šermíř, který ovládá styl tří mečů. Sní o tom stát se nejlepším šermířem na světě.</p>
            </div>
          </div>
        </div>
      </div>

     
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/nami-profile.webp" alt="Nami" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Nami</h5>
              <p class="card-text">Navigátorka posádky, sní o tom zmapovat celý svět.</p>
            </div>
          </div>
        </div>
      </div>

     
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/ussop-profile.webp" alt="Usopp" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Usopp</h5>
              <p class="card-text">Odstřelovač a vynálezce. Chce být statečným válečníkem moře.</p>
            </div>
          </div>
        </div>
      </div>

     
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/sanji-profile.webp" alt="Sanji" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Sanji</h5>
              <p class="card-text">Kuchař a bojovník. Sní o nalezení All Blue.</p>
            </div>
          </div>
        </div>
      </div>

      
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/chopper-profile.webp" alt="Chopper" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Tony Tony Chopper</h5>
              <p class="card-text">Lékař posádky, sob, který snědl Ďáblovo ovoce.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/robin-profile.webp" alt="Robin" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Nico Robin</h5>
              <p class="card-text">Archeoložka. Umí číst Poneglyfy a sní o objevení pravdy o historii.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/franky-profile.webp" alt="Franky" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Franky</h5>
              <p class="card-text">Kyborg a stavitel lodí. Postavil loď Thousand Sunny.</p>
            </div>
          </div>
        </div>
      </div>

      
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/brook-profile.webp" alt="Brook" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Brook</h5>
              <p class="card-text">Hudebník a kostlivec. Oživený díky Ďáblovu ovoci Yomi Yomi.</p>
            </div>
          </div>
        </div>
      </div>

      
      <div class="col">
        <div class="card h-100">
          <span class="fi fi-jp card-flag"></span>
          <div class="card-content">
            <img src="images/jinbe-profile.webp" alt="Jinbe" class="card-img">
            <div class="card-body">
              <h5 class="card-title">Jinbe</h5>
              <p class="card-text">Bývalý kapitán rybářských pirátů a kormidelník posádky Straw Hat. Je mistr v rybářském karate.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <?= $this->endSection(); ?>