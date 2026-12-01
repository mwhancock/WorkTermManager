<?php
session_start();

if (($_SESSION['type'] ?? '') !== 'Coordinator') {
    header('Location: ../index.php');
    exit;
}
?>
