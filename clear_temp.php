<?php
require "db.php";

// Clear temp table
$conn->exec("TRUNCATE TABLE products_temp");

header("Location: index.html");
exit;
?>
