<?php

session_start();

require "config/database.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {

    echo json_encode([
        "success" => true,
        "authenticated" => false
    ]);

    exit;
}

try {

    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("
        SELECT id, name, email
        FROM users
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ":id" => $_SESSION["user_id"]
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        session_destroy();

        echo json_encode([
            "success" => true,
            "authenticated" => false
        ]);

        exit;
    }

    echo json_encode([
        "success" => true,
        "authenticated" => true,
        "user" => $user
    ]);

} catch(Exception $e) {

    echo json_encode([
        "success" => false,
        "authenticated" => false,
        "message" => $e->getMessage()
    ]);
}
