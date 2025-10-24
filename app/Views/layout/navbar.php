<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand ms-auto" href="#">One Piece</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mynavbar">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
          <?= anchor("/", "Domů", ["class"=>"nav-link"]); ?>
          </li>
          <li class="nav-item">
            <?= anchor("Postavy", "Postavy", ["class"=>"nav-link"]); ?>
          </li>
          <li class="nav-item">
            <?= anchor("Daberi", "Dabéři", ["class"=>"nav-link"]); ?>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="" role="button" data-bs-toggle="dropdown">Oceany</a>
            <ul class="dropdown-menu">
              <li><?= anchor("NorthBlue", "North Blue", ["class"=>"dropdown-item"]); ?></li>
              <li><?= anchor("SouthBlue", "South Blue", ["class"=>"dropdown-item"]); ?></li>
              <li><?= anchor("WestBlue", "West Blue", ["class"=>"dropdown-item"]); ?></li>
              <li><?= anchor("EastBlue", "East Blue", ["class"=>"dropdown-item"]); ?></li>
            </ul>
          </li>
          <li class="nav-item"><?= anchor("Novinky", "Novinky", ["class"=>"nav-link"]); ?></li>
          <li class="nav-item">
            <a class="nav-link" href="Dalsi.html">Další</a>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="btn btn-outline-light me-2" href="login.html">Přihlášení</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-warning" href="register.html">Registrace</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>