<?php

session_start();

$_SESSION = [];

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

if (
    isset($_SERVER["HTTP_ACCEPT"]) &&
    strpos($_SERVER["HTTP_ACCEPT"], "application/json") !== false
) {

    header("Content-Type: application/json");

    echo json_encode([
        "success" => true,
        "message" => "Session closed"
    ]);

    exit;
}

header("Location: /astralyx/frontend/login.html");
exit;
