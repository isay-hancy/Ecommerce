<?php

include 'config.php';

echo "<h2>Products in the connected database</h2>";

$products = $conn->query(
   "SELECT id, name, category, price FROM products ORDER BY category, name"
);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
      </tr>";

while ($row = $products->fetch(PDO::FETCH_ASSOC)) {
   echo "<tr>";
   echo "<td>" . htmlspecialchars($row['id']) . "</td>";
   echo "<td>" . htmlspecialchars($row['name']) . "</td>";
   echo "<td>" . htmlspecialchars($row['category']) . "</td>";
   echo "<td>" . htmlspecialchars($row['price']) . "</td>";
   echo "</tr>";
}

echo "</table>";
?>