<?php

$mysqli = new mysqli(
    "localhost",
    "root",
    "",
    "StudentWorkTerms"
);

if($mysqli->connect_errno)
{
    die("Database connection failed.");
}

?>
