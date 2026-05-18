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

try {

    $db = new Database();

    $conn = $db->connect();

    $sql = "
        SELECT *
        FROM leads
        WHERE user_id = :user_id
        ORDER BY id DESC
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $_SESSION["user_id"]
    ]);

    $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "leads" => $leads
    ]);

} catch(Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}