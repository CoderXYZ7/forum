<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

$nickname = $_SESSION["username"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="style.css">
    <script src="chat.js" defer></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Chat</h1>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
        <div class="chat-container">
            <div class="chat-messages">
                <!-- Messages will be loaded here -->
            </div>
            <div class="chat-input-area">
                <form>
                    <textarea id="content" name="content" placeholder="Type a message..." required></textarea>
                    <button type="submit" class="btn btn-send">Send</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
