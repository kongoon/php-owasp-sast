<?php

$user = $_GET['id'];
$query = "SELECT * FROM users WHERE id = " . $user;
mysqli_query($conn, $query);

$xss = $_POST['name'];
echo "Hello " . $xss;

$safe = htmlspecialchars($_GET['safe']);
echo $safe;
