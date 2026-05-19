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

$root = realpath(__DIR__ . "/..");
$worker = $root . DIRECTORY_SEPARATOR . "worker" . DIRECTORY_SEPARATOR . "main.py";
$python = $root . DIRECTORY_SEPARATOR . ".venv" . DIRECTORY_SEPARATOR . "Scripts" . DIRECTORY_SEPARATOR . "python.exe";

if (!file_exists($python)) {
    $python = "python";
}

$command = '"' . $python . '" "' . $worker . '" 2>&1';
$output = [];
$exitCode = 0;

exec($command, $output, $exitCode);

echo json_encode([
    "success" => $exitCode === 0,
    "message" => $exitCode === 0 ? "Automation completed" : "Automation finished with errors",
    "exit_code" => $exitCode,
    "output" => array_slice($output, -30)
]);

