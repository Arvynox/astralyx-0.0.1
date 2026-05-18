<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "config/database.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);

    exit;
}

$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

if (!$name || !$email || !$password) {

    echo json_encode([
        "success" => false,
        "message" => "Missing fields"
    ]);

    exit;
}

$passwordHash = password_hash(
    $password,
    PASSWORD_BCRYPT
);

try {

    $db = new Database();

    $conn = $db->connect();

    $sql = "
        INSERT INTO users
        (name, email, password_hash)
        VALUES
        (:name, :email, :password_hash)
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":password_hash" => $passwordHash
    ]);

    echo json_encode([
        "success" => true,
        "message" => "User created"
    ]);

} catch(PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}