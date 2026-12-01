<?php
session_start();

if (($_SESSION['type'] ?? '') !== 'Employer') {
    header('Location: ../index.php');
    exit;
}
?>
