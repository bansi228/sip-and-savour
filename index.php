<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sip & Savour</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link rel="stylesheet" href="assets/css/styles.css">
  <style>.btn-primary {
  background-color: #bca9f5;
  border: none;
  font-weight: 600;
}
.btn-primary:hover {
  background-color: #a68cf1;
}
</style>
</head>
<body>
 
 <?php include 'backbutton.php'; ?>
  <div class="bg-grad"></div>
  <div class="noise"></div>

  <div class="container">
    <nav class="navbar navbar-expand-lg mt-3 px-3">
      <a class="navbar-brand fw-bold" href="#">
        <span class="logo-bubble">🥂</span>
        <span class="ms-2">Sip & Savour</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item px-2"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item px-2"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item px-2"><a class="btn btn-primary rounded-pill" href="potion.php">Potion Path</a></li>
          <li class="nav-item px-2"><a class="btn btn-primary rounded-pill" href="recipes.php">All Recipes</a></li>
          <li class="nav-item px-2"><a class="btn btn-primary rounded-pill" href="newsletter.php">newsletter</a></li>
          
          <li class="nav-item px-2">
  <a class="btn btn-primary rounded-pill d-flex align-items-center justify-content-center gap-2" href="login.php">
    <i class="bi bi-person-gear"></i>
  </a>
</li>

        </ul>
      </div>
    </nav>


    <!-- HERO -->
    <section class="my-4">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <h1 class="display-5 fw-bold mb-3">Sip & Savour  <span class="text-gradient">Every Splash of Flavor.</span></h1>
          <p class="small-muted mb-3">Wholesome, cheerful drinks crafted to spark smiles, soothe your soul, and add color to every moment.</p>
          <div class="search-wrap blur-glass p-2 p-md-3">
            <div class="input-group">
              <span class="input-group-text">🔎</span>
              <input id="searchInput" type="text" class="form-control" placeholder="Search Potions by name, fruit, herb, color…" />
              <button id="clearBtn" class="btn btn-outline-secondary">Clear</button>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-card">
            <img src="uploads\lavender4.0.jpg" class="hero-img" alt="hero drink">
            <span class="hero-badge">Whispers of Lavender</span>
          </div>
        </div>
      </div>
    </section>

    <!-- GALLERY -->
    <section id="gallery" class="pb-5">
      <h2 class="fw-semibold mb-3">Featured Potions</h2>
      <div class="row g-4" id="cardGrid">
        <!-- Cards injected by JS -->
      </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="pb-5">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <img src="uploads\pastels.jpg" class="about-img float-anim" alt="about">
        </div>
        <div class="col-lg-6">
          <div class="about-card blur-glass">
            <h3 class="fw-bold">Our Story,Behind the Flavors, One Sip at a Time</h3>
            <ul class="small-muted mt-3">
              <p>Welcome to Sip & Savor, your ultimate destination for discovering, creating, and enjoying delightful drinks from around the world! Whether you’re a coffee enthusiast, a smoothie lover, or a cocktail experimenter, we’re here to bring the perfect sip to your glass.</p>
              <p>At Sip & Savor, we believe that every drink tells a story. From refreshing mocktails to cozy hot beverages, our goal is to inspire your taste buds and spark your creativity. We carefully curate recipes, tips, and guides that are easy to follow, fun to make, and delicious to enjoy.</p>
              <p>Our mission is simple: to make drink-making simple, enjoyable, and satisfying for everyone. Whether you’re a beginner or a seasoned mixologist, you’ll find something here to quench your curiosity and your thirst.</p>
              <p>So grab your favorite cup, explore our recipes, and join us on this flavorful journey. Because every sip should be savored.</p>
            </ul>
          </div>
        </div>
      </div>
    </section>


    <!-- SLIDESHOW -->
<section class="pb-5">
  <h2 class="fw-semibold mb-3 text-center">Upcoming Potions</h2>

  <div id="drinkCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <div class="grid-gallery">
          <img src="uploads/up4.jpg" class="grid-img" alt="Drink 1">
          <img src="uploads/up5.jpg" class="grid-img" alt="Drink 2">
          <img src="uploads/up6.jpg "class="grid-img" alt="Drink 3">
          <img src="uploads/up7.jpg" class="grid-img" alt="Drink 4">
        </div>
      </div>

      <div class="carousel-item">
        <div class="grid-gallery">
          <img src="uploads/up8.jpg" class="grid-img" alt="Drink 5">
          <img src="uploads/up1.jpg" class="grid-img" alt="Drink 6">
          <img src="uploads/up2.jpg" class="grid-img" alt="Drink 7">
          <img src="uploads/up3.jpg" class="grid-img" alt="Drink 8">
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#drinkCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#drinkCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>
<section class="pb-5 text-center">
  <h2 class="fw-semibold mb-4">Whispers from Those Who’ve Sipped the Magic</h2>
  <div class="row g-3 justify-content-center">
    <div class="col-md-3">
      <div class="blur-glass p-3 rounded-4">
        <p class="small-muted">“Every recipe feels like a little love letter in a glass. I’ve fallen in love with drinks again!”</p>
        <strong>— Ira</strong>
      </div>
    </div>
    <div class="col-md-3">
  <div class="blur-glass p-3 rounded-4">
    <p class="small-muted">“Each sip feels like a tiny celebration — colors, aromas, and joy all in one cup.”</p>
    <strong>— Yashi</strong>
  </div>
</div>

    <div class="col-md-3">
      <div class="blur-glass p-3 rounded-4">
        <p class="small-muted">“Sip & Savour makes me smile every morning. The colors, the calm, the creativity ✨”</p>
        <strong>— Anya</strong>
      </div>
    </div>
  </div>
</section>


   <footer class="py-4 text-center mt-4 rounded-3 blur-glass">
  <small class="d-block small-muted mb-2">
    May every sip awaken your senses, every flavor tell a story, and every drink remind you to pause, breathe, and savor the simple joys that make life truly delightful.
  </small>
  <small class="d-block" style="color: #9b8fc2;">
    @sipandsavour at INSTAGRAM
  </small>
</footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
