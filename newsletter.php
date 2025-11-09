<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $preference = $_POST['preference'];

    // Validation
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $error = "🌸 Oops! Name should only contain letters.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "📧 Please enter a valid email address with '@'.";
    } elseif (!empty($phone) && !preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "📱 Phone number must be exactly 10 digits.";
    } else {
        // If everything is valid, insert into DB
        $sql = "INSERT INTO newsletter (name, email, phone, preference)
                VALUES ('$name', '$email', '$phone', '$preference')";
        if (mysqli_query($conn, $sql)) {
            $success = "💌 Yay! You’ve joined our newsletter successfully!";
        } else {
            $error = "⚠️ Something went wrong. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Join Our Newsletter | Sip & Savour</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="assets/css/styles.css">
<style>
body {
  background-color: #F7F3FE;
  font-family: 'Playfair Display', serif;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.form-container {
  background-color: #ffffff;
  border-radius: 25px;
  padding: 40px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.05);
  text-align: center;
  width: 400px;
}
h2 {
  color: #4b3b92;
  font-weight: 700;
}
.btn-primary {
  background-color: #bca9f5;
  border: none;
  font-weight: 600;
}
.btn-primary:hover {
  background-color: #a68cf1;
}
input.form-control, select.form-control {
  border-radius: 50px;
  text-align: center;
}
.alert {
  border-radius: 20px;
  margin-top: 20px;
  font-size: 15px;
  font-weight: 500;
}
.alert-success {
  background-color: #e6f4ea;
  color: #3a663a;
  border: none;
}
.alert-danger {
  background-color: #fff0f2;
  color: #b93a46;
  border: none;
}
</style>
</head>
<body>
  <?php include 'backbutton.php'; ?>
  
  <div class="form-container">
    
    <h2>Join Our Newsletter</h2>
    <p class="text-muted mb-4">Stay updated with cheerful new potions and flavours ✨</p>

    <form action="" method="POST" novalidate>
      <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
      </div>
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
      </div>
      <div class="mb-3">
        <input type="tel" name="phone" class="form-control" placeholder="Phone Number ">
      </div>
      <div class="mb-3">
        <select name="preference" class="form-control">
          <option value="">What do you love most?</option>
          <option value="coffee">Coffee</option>
          <option value="mocktails">Mocktails</option>
          <option value="desserts">Desserts</option>
          <option value="offers">Exclusive Offers</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-100 rounded-pill">Subscribe</button>
    </form>

    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  </div>
</body>
</html>
