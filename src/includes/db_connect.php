<?php

$mysqli = new mysqli(
    "localhost",
    "root",
    "Crisis11wizard!",
    "StudentWorkTerms"
);

if($mysqli->connect_errno)
{
    die("Database connection failed.");
}

?>
