<?php
require __DIR__ . '/connect.php';

$exam = $pdo->query('SELECT * FROM exam_buses')->fetchAll();
$cities = $pdo->query('SELECT * FROM exam_cities')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>city</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>buses</h1>
  <p><a href="add.php">Add citiesr</a></p>

  <table border="1">
    <tr>
      <th>ID</th>
      <th>Name</th>
      
    
    </tr>
    <?php foreach ($exam as $buses): ?>
      <tr>
        <td><?= htmlspecialchars($buses['buses_id']) ?></td>
        <td><?= htmlspecialchars($buses['buses_name']) ?></td>
        
        
      </tr>
    <?php endforeach; ?>
  </table>

  <h1>cities</h1>
  <table border="1">
    <tr>
      <th>city ID</th>
      <th>city Name</th>
      
    </tr>
    <?php foreach ($exam as $cities): ?>
      <tr>
        <td><?= htmlspecialchars($city['city_id']) ?></td>
        <td><?= htmlspecialchars($city['city_name']) ?></td>
        
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>