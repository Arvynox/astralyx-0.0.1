<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);

    exit;
}

$apiUrl = "http://localhost:8080";
$apiKey = "BQYHJGJHJ";
$instance = "astralyx";

function request_json($url, $headers = []) {

    $curl = curl_init($url);

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => $headers
    ]);

    $body = curl_exec($curl);
    $error = curl_error($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($body === false) {
        return [
            "ok" => false,
            "status" => 0,
            "error" => $error
        ];
    }

    return [
        "ok" => $status >= 200 && $status < 300,
        "status" => $status,
        "data" => json_decode($body, true)
    ];
}

$root = request_json($apiUrl);
$state = request_json(
    $apiUrl . "/instance/connectionState/" . urlencode($instance),
    ["apikey: " . $apiKey]
);

$connectionState = $state["data"]["instance"]["state"] ?? "unknown";

echo json_encode([
    "success" => true,
    "evolution" => [
        "online" => $root["ok"],
        "status" => $root["status"],
        "version" => $root["data"]["version"] ?? null,
        "manager" => $root["data"]["manager"] ?? $apiUrl . "/manager/"
    ],
    "whatsapp" => [
        "instance" => $instance,
        "state" => $connectionState,
        "connected" => $connectionState === "open"
    ]
]);

