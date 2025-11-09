<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel | Sip & Savour</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
     background: url('uploads/Screenshot 2025-11-09 172907.png') no-repeat center center/cover;
   

      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      color: #b881c9ff;
    }

    .panel {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(8px);
      border-radius: 25px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.15);
      padding: 50px 70px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .panel:hover {
      box-shadow: 0px 15px 35px rgba(0,0,0,0.25);
    }

    h1 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      color: #000000ff;
      margin-bottom: 10px;
    }

    p {
      font-size: 1.1rem;
      color: #6B6459;
      margin-bottom: 40px;
    }

    .btn-custom {
      display: block;
      width: 220px;
      margin: 15px auto;
      padding: 15px 0;
      border: none;
      border-radius: 40px;
      background: linear-gradient(135deg, #b9a0c1ff, #a378acff);
      color: white;
      font-size: 1.1rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
      transition: all 0.3s ease;
      text-decoration: none;

    }

    .btn-custom:hover {
      background: linear-gradient(135deg, #9d7ea5ff, #965bb4ff);
      transform: scale(1.05);
      box-shadow: 0 8px 18px rgba(0,0,0,0.3);
    }

    .emoji {
      font-size: 1.8rem;
      margin-right: 8px;
    }
  </style>
</head>

<body>
 
  <div class="panel">
    <h1>Welcome to Sip & Savour</h1>
    <p>Manage your delightful potions here 🍹</p>
    <a href="admin_add_drink.php" class="btn-custom"><span class="emoji">🥤</span>Add Drinks</a>
    <a href="newsletter_data.php" class="btn-custom"><span class="emoji">📜</span>User Data</a>
    <a href="logout.php" class="btn-custom"><span class="emoji">🚪</span>Logout</a>
  </div>
</body>
</html>
