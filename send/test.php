<?php
include_once('server/config.php');
$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);

// Check if the connection was successful
if ($db->connect_errno) {
  die('Failed to connect to MySQL: ' . $db->connect_error);
}

// Check if the column already exists
$result = $db->query("SHOW COLUMNS FROM users LIKE 'info'");
if ($result->num_rows == 0) {
  // Column does not exist, create it with a default value of 0
  $db->query("ALTER TABLE users ADD COLUMN info INT DEFAULT 0");
}