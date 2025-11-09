<?php
include 'config.php'; // Database connection

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin_users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

   if (mysqli_num_rows($result) == 1) {
    $_SESSION['admin'] = $email;
    header("Location: admin.php");
    exit();
} else {
    echo "<script>alert('Hmm… This potion didn’t work 🍓✨ Give it another stir!');</script>";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sip & Savour | Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #F7F3FE;
      font-family: 'Playfair Display', serif;
      color: #333;
    }
    .login-container {
      max-width: 420px;
      margin: 90px auto;
      background: #fff;
      border-radius: 25px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 40px;
      text-align: center;
    }
    h2 {
      font-weight: 700;
      font-size: 32px;
      margin-bottom: 10px;
    }
    p {
      font-size: 14px;
      color: #777;
    }
    .form-control {
      border-radius: 12px;
      padding: 12px;
    }
    .btn-login {
      background-color: #a48dd9;
      color: white;
      border-radius: 12px;
      width: 100%;
      padding: 10px;
      font-weight: 600;
      transition: 0.3s;
      border: none;
    }
    .btn-login:hover {
      background-color: #8d75c7;
    }
    .logo {
      font-size: 26px;
      font-weight: bold;
      color: #9f8bd6;
    }
    .logo span {
      color: #6b5ab8;
    }
  </style>
</head>

<body>
   <?php include 'backbutton.php'; ?>

  <div class="login-container">
    <div class="logo mb-3">☕ Sip <span>&</span> Savour</div>
    <h2>Admin Login</h2>
    <p>Access your secret potion path</p>

    <form method="POST" action="">
      <div class="mb-3 mt-4 text-start">
        <label class="form-label">Email</label>
        <input type="text" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-4 text-start">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn-login">Login</button>
    </form>
  </div>
</body>
</html>
