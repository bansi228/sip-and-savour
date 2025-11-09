<?php
include('config.php');

// Fetch all records
$sql = "SELECT * FROM newsletter ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Newsletter Subscribers | Sip & Savour</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #F7F3FE;
      font-family: 'Poppins', sans-serif;
      color: #4E5424;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 60px auto;
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.1);
      padding: 40px;
      transition: all 0.3s ease-in-out;
    }

    .container:hover {
      box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.15);
    }

    h2 {
      font-family: 'Playfair Display', serif;
      text-align: center;
      color: #4E5424;
      font-weight: 600;
      margin-bottom: 40px;
      letter-spacing: 1px;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 10px;
    }

    thead {
      background-color: #C1B3A0;
      color: #fff;
    }

    th {
      padding: 12px;
      text-align: center;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    td {
      background-color: #fdfdfc;
      text-align: center;
      padding: 12px;
      border-radius: 10px;
      color: #4E5424;
      vertical-align: middle;
    }

    tr {
      transition: all 0.2s ease-in-out;
    }

    tr:hover td {
      background-color: #F0EEEC;
      transform: scale(1.01);
    }

    .no-data {
      text-align: center;
      padding: 40px;
      color: #4E5424;
      font-style: italic;
      background-color: #f9f7f6;
      border-radius: 15px;
      box-shadow: inset 0px 2px 6px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>
<?php include 'backbutton.php'; ?>

  <div class="container">
    <h2>Our Lovely Newsletter Family 💌</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Preference</th>
              <th>Joined On</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $count = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $count++; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['phone']); ?></td>
                <td><?= htmlspecialchars($row['preference']); ?></td>
                <td><?= htmlspecialchars($row['created_at']); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="no-data">No subscribers yet — your café family is waiting to grow ☕</div>
    <?php endif; ?>
  </div>

</body>
</html>
