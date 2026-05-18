<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header(
        "Location: /astralyx/frontend/login.html"
    );

    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>
    Welcome to Astralyx Dashboard
</h1>

<p>
    Session working correctly.
</p>

<a href="/astralyx/frontend/leads.html">
    Go to Leads
</a>

</body>
</html>