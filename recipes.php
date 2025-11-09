<?php
include 'config.php'; // database connection

// Fetch all drinks from the database
$sql = "SELECT * FROM drinks ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sip & Savour - Recipes</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="assets/css/styles.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #fafafa;
            font-family: 'Playfair Display', serif;
        }
        
       
        .brand {
            font-weight: bold;
            color: #444;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .card img {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }
        .tag {
            background-color: #f0f0f0;
            border-radius: 30px;
            font-size: 12px;
            padding: 4px 10px;
            margin-right: 5px;
            color: #555;
        }
        .section-title {
            font-size: 28px;
            margin-top: 20px;
            text-align: center;
            color: #333;
        }
        .card-body h5 {
            font-weight: 600;
        }
        .container {
            max-width: 1200px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
  <div class="noise"></div>

    <!-- Navbar -->
     <nav class="navbar navbar-expand-lg mt-3 px-3">
    <a class="navbar-brand fw-bold" href="index.php">
      <span class="logo-bubble">🥂</span>
      <span class="ms-2">Sip & Savour</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item px-2"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
        <li class="nav-item px-2"><a class="nav-link" href="index.php#about">About</a></li>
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

  <?php include 'backbutton.php'; ?>

    
        <h2 class="section-title mb-4">Our Signature Drinks</h2>
        <div class="row g-4">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="col-md-4">';
                    echo '<div class="card">';
                    if (!empty($row["image"])) {
                        echo '<img src="'.$row["image"].'" class="card-img-top" alt="'.$row["name"].'">';
                    } else {
                        echo '<img src="default-drink.jpg" class="card-img-top" alt="Default Drink">';
                    }
                    echo '<div class="card-body">';
                    echo '<h5 class="card-title">'.htmlspecialchars($row["name"]).'</h5>';
                    echo '<p class="text-muted"><strong>Color:</strong> '.htmlspecialchars($row["color"]).'</p>';
                    
                    // tags (drink types)
                    $types = explode(",", $row["type"]);
                    foreach ($types as $t) {
                        echo '<span class="tag">'.htmlspecialchars(trim($t)).'</span>';
                    }

                    echo '<h6 class="mt-3 fw-bold">Ingredients</h6>';
                    echo '<p>'.nl2br(htmlspecialchars($row["ingredients"])).'</p>';

                    echo '<h6 class="fw-bold">Method</h6>';
                    echo '<p>'.nl2br(htmlspecialchars($row["directions"])).'</p>';
                    echo '</div></div></div>';
                }
            } else {
                echo "<p class='text-center text-muted'>No drinks added yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
