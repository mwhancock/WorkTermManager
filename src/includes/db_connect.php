<?php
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
