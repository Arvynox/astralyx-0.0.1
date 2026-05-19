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

$leadId = $_POST["lead_id"] ?? "";

if (!$leadId) {

    echo json_encode([
        "success" => false,
        "message" => "Missing lead id"
    ]);

    exit;
}

try {

    $db = new Database();
    $conn = $db->connect();

    $sql = "
        UPDATE leads
        SET status = 'pending'
        WHERE id = :id
        AND user_id = :user_id
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":id" => $leadId,
        ":user_id" => $_SESSION["user_id"]
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Lead queued again"
    ]);

} catch(Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}

