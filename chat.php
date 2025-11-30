<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

$nickname = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="chat.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Chat</h1>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
        <div class="chat-container">
            <div class="chat-messages">
                <!-- I messaggi verranno caricati qui -->
            </div>
            <div class="chat-input">
                <form>
                    <textarea id="content" name="content" placeholder="Scrivi un messaggio..." required></textarea>
                    <button type="submit" class="btn btn-send">Invia</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
