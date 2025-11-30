<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] == true) {
    header("Location: chat.php");
    exit;
}


$nickname = $_SESSION["username"];
