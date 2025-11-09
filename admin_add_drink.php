<?php
include 'config.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $color = $_POST['color'];
    $type = $_POST['type'];
    $ingredients = $_POST['ingredients'];
    $directions = $_POST['directions'];

    // Image upload handling
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . time() . "_" . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image = $target_file;
    } else {
        $image = "";
    }

    // Prepared statement to safely insert data
    $stmt = $conn->prepare("INSERT INTO drinks (name, color, type, ingredients, directions, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $color, $type, $ingredients, $directions, $image);

    if ($stmt->execute()) {
        echo "<script>alert('Drink added successfully!'); window.location.href='recipes.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Drink | Sip & Savour</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { background-color: #F7F3FE; font-family: 'Poppins', sans-serif; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; background: white; margin: 60px auto; padding: 40px; border-radius: 25px; box-shadow: 0 4px 20px rgba(200, 180, 255, 0.2); }
        h2 { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 600; text-align: center; color: #4E3960; margin-bottom: 20px; }
        label { font-weight: 500; color: #5B4E7A; display: block; margin-bottom: 8px; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px 15px; border: 2px solid #E2DDF2; border-radius: 12px; font-size: 15px; outline: none; background-color: #FBFAFF; transition: 0.2s ease; }
        input[type="text"]:focus, textarea:focus, input[type="file"]:focus { border-color: #B9A7F9; box-shadow: 0 0 0 3px rgba(185, 167, 249, 0.2); }
        textarea { resize: none; }
        .btn { background: linear-gradient(135deg, #A68CF1, #BCA9F5); color: white; font-weight: 600; border: none; padding: 12px; width: 100%; border-radius: 12px; cursor: pointer; font-size: 16px; transition: 0.3s; }
        .btn:hover { background: linear-gradient(135deg, #977FEA, #A790F7); transform: translateY(-2px); box-shadow: 0 6px 15px rgba(166, 140, 241, 0.3); }
        .form-group { margin-bottom: 20px; }
        .top-link { display: block; text-align: center; margin-bottom: 25px; font-size: 15px; }
        .top-link a { color: #7B61FF; text-decoration: none; font-weight: 500; }
        .top-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<?php include 'backbutton.php'; ?>
<div class="container">
    <h2>Add a New Portion ✨</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Drink Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Color</label>
            <input type="text" name="color">
        </div>

        <div class="form-group">
            <label>Type</label>
            <input type="text" name="type">
        </div>

        <div class="form-group">
            <label>Ingredients</label>
            <textarea name="ingredients" rows="3"></textarea>
        </div>

        <div class="form-group">
            <label>Directions</label>
            <textarea name="directions" rows="3"></textarea>
        </div>

        <div class="form-group">
            <label>Drink Image</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Add Drink</button>
    </form>
</div>
</body>
</html>
