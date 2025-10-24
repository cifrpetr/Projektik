<?= $this->extend("layout/template"); ?>

<?= $this->section("content"); ?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>One Piece - Domů</title>
  <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="node_modules/bootswatch/dist/slate/bootstrap.min.css">
  <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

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

    .carousel-item img {
      width: 100%;
      height: 600px;
      object-fit: cover;
    }

    body {
      overflow-x: hidden;
    }

    h1 {
      font-size: 2rem;
    }

    p {
      font-size: 1rem;
    }


    .progress-wrapper {
      position: relative;
      margin-bottom: 1rem;
    }
    .progress-percent {
      position: absolute;
      top: -30px;
      right: 0;
      font-weight: 700;
      font-size: 1.5rem;
      color: #f39c12; 
      text-shadow: 1px 1px 2px rgba(0,0,0,0.6);
    }

    #editor {
      min-height: 200px;
    }

    @media (max-width: 767px) {
      h1 {
        font-size: 1.5rem;
      }

      p {
        font-size: 0.9rem;
      }

      .carousel-item img {
        height: 250px;
      }
    }
    .ck-editor__editable {
  color: #000000 !important; 
}

  </style>
</head>
<body>

  <!-- Navbar -->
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
          <li class="nav-item"><a class="nav-link" href="Novinky.html">Novinky</a></li>
          <li class="nav-item"><a class="nav-link active" href="Dalsi.html">Další</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-outline-light me-2" href="login.html">Přihlášení</a></li>
          <li class="nav-item"><a class="btn btn-warning" href="register.html">Registrace</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Progress bar -->
  <div class="container mt-4">
    <h5>Progress 2.6</h5>
    <div class="progress-wrapper">
      <div class="progress-percent">85%</div>
      <div class="progress" style="height: 30px;">
        <div 
          class="progress-bar progress-bar-striped progress-bar-animated bg-warning" 
          role="progressbar" 
          style="width: 85%;" 
          aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
        </div>
      </div>
    </div>
  </div>

  <!-- Formulář pro otázku -->
  <div class="container mt-5 mb-5">
    <h3>Máte otázku? Zeptejte se nás!</h3>
    <form id="questionForm" onsubmit="submitForm(event)">
      <div class="mb-3">
        <label for="userEmail" class="form-label">Váš e-mail</label>
        <input type="email" class="form-control" id="userEmail" placeholder="např. muj@email.cz" required>
      </div>
      <div class="mb-3">
        <label for="editor" class="form-label">Vaše otázka</label>
        <textarea id="editor" name="editor" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Odeslat</button>
    </form>
  </div>

  <script>
    let editorInstance;

    ClassicEditor
      .create( document.querySelector( '#editor' ), {
        toolbar: [ 'bold', 'italic', 'underline', '|', 'bulletedList', 'numberedList', '|', 'link', 'undo', 'redo' ]
      })
      .then(editor => {
        editorInstance = editor;
      })
      .catch(error => {
        console.error(error);
      });

    function submitForm(event) {
      event.preventDefault();

      const email = document.getElementById('userEmail').value;
      const question = editorInstance.getData();

      if(!email) {
        alert('Prosím zadejte e-mail.');
        return;
      }
      if(question.trim() === '') {
        alert('Prosím napište otázku.');
        return;
      }


      alert('Děkujeme za Vaši otázku!');

      document.getElementById('questionForm').reset();
      editorInstance.setData('');
    }
  </script>

</body>
</html>


<?= $this->endSection(); ?>