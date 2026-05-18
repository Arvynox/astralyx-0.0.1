<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "config/database.php";

$db = new Database();

$conn = $db->connect();

echo "Database Connected!";