<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require "config/database.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);

    exit;
}

$name = $_POST["name"] ?? "";
$phone = $_POST["phone"] ?? "";

if (!$name || !$phone) {

    echo json_encode([
        "success" => false,
        "message" => "Missing fields"
    ]);

    exit;
}

try {

    $db = new Database();

    $conn = $db->connect();

    $sql = "
        INSERT INTO leads
<<<<<<< HEAD
        (user_id, name, phone, status)
        VALUES
        (:user_id, :name, :phone, :status)
=======
        (user_id, name, phone)
        VALUES
        (:user_id, :name, :phone)
>>>>>>> 4700651a57685574aaae467e49d1485da9863917
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $_SESSION["user_id"],
        ":name" => $name,
<<<<<<< HEAD
        ":phone" => $phone,
        ":status" => "pending"
=======
        ":phone" => $phone
>>>>>>> 4700651a57685574aaae467e49d1485da9863917
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Lead created"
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
