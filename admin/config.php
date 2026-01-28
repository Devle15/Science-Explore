<?php
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}
?>