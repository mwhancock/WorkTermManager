<?php

// Connection defaults, shared by everyone on the project. A developer can point
// at their own database without editing this file: put overrides in
// db_connect.local.php next to it. That file is gitignored, so it stays on the
// machine it was written for, and when it is absent -- a teammate's clone, CI --
// the values below are used exactly as they always were.
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "Crisis11wizard!";
$dbName = "StudentWorkTerms";

$localConfig = __DIR__ . "/db_connect.local.php";
if (is_file($localConfig))
{
    require $localConfig;
}

$mysqli = new mysqli(
    $dbHost,
    $dbUser,
    $dbPass,
    $dbName
);

if($mysqli->connect_errno)
{
    die("Database connection failed.");
}

?>
