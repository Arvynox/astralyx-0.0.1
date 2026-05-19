<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require "config/database.php";

header("Content-Type: application/json");

<<<<<<< HEAD
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (!$email || !$password) {

    echo json_encode([
        "success" => false,
        "message" => "Missing fields"
    ]);

    exit;
}

=======
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

>>>>>>> 4700651a57685574aaae467e49d1485da9863917
try {

    $db = new Database();

    $conn = $db->connect();

    $sql = "
        SELECT *
        FROM users
        WHERE email = :email
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        echo json_encode([
            "success" => false,
            "message" => "User not found"
        ]);

        exit;
    }

    if (
        !password_verify(
            $password,
            $user["password_hash"]
        )
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Wrong password"
        ]);

        exit;
    }

    $_SESSION["user_id"] =
        $user["id"];

    echo json_encode([
        "success" => true,
        "message" => "Login successful"
    ]);

} catch(Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

<<<<<<< HEAD
}
=======
}
>>>>>>> 4700651a57685574aaae467e49d1485da9863917
