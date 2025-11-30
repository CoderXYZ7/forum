<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit and Delete Messages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .message {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            padding: 10px;
            position: relative;
        }
        .nickname {
            font-weight: bold;
        }
        .time {
            color: #888;
            font-size: 0.8em;
        }
        .options {
            position: absolute;
            top: 5px;
            right: 10px;
        }
        input[type="text"] {
            width: 200px;
        }
    </style>
</head>
<body>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    die("Accesso non autorizzato.");
}

function getDBConnection() {
    $servername = "tmhome.tplinkdns.com";
    $username = "chatuser";
    $password = "chatpsw";
    $dbname = "chat";
    $port = "11506";

    $conn = new mysqli($servername, $username, $password, $dbname, $port);

    if ($conn->connect_error) {
        die("Connessione fallita: " . $conn->connect_error);
    }

    return $conn;
}

$conn = getDBConnection();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["delete"])) {
        $content = htmlspecialchars($_POST["content"], ENT_QUOTES, 'UTF-8');
        $time = htmlspecialchars($_POST["time"], ENT_QUOTES, 'UTF-8');
        $nickname = htmlspecialchars($_POST["nickname"], ENT_QUOTES, 'UTF-8');

        $stmt = $conn->prepare("DELETE FROM chat1 WHERE content = ? AND time = ? AND nickname = ?");
        $stmt->bind_param("sss", $content, $time, $nickname);

        if ($stmt->execute()) {
            echo "Messaggio eliminato correttamente.";
        } else {
            echo "Errore nell'eliminazione del messaggio: " . $stmt->error;
        }

        $stmt->close();
    }

    if (isset($_POST["edit"])) {
        $content = htmlspecialchars($_POST["content"], ENT_QUOTES, 'UTF-8');
        $time = htmlspecialchars($_POST["time"], ENT_QUOTES, 'UTF-8');
        $nickname = htmlspecialchars($_POST["nickname"], ENT_QUOTES, 'UTF-8');
        $new_content = htmlspecialchars($_POST["new_content"], ENT_QUOTES, 'UTF-8');

        $stmt = $conn->prepare("UPDATE chat1 SET content = ? WHERE content = ? AND time = ? AND nickname = ?");
        $stmt->bind_param("ssss", $new_content, $content, $time, $nickname);

        if ($stmt->execute()) {
            echo "Messaggio modificato correttamente.";
        } else {
            echo "Errore nella modifica del messaggio: " . $stmt->error;
        }

        $stmt->close();
    }
}

$sql = "SELECT content, nickname, time FROM chat1 ORDER BY time DESC";
$result = $conn->query($sql);

if ($result === false) {
    echo "Errore nella query: " . $conn->error;
} else {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $content = htmlspecialchars($row["content"], ENT_QUOTES, 'UTF-8');
            $nickname = htmlspecialchars($row["nickname"], ENT_QUOTES, 'UTF-8');
            $time = htmlspecialchars($row["time"], ENT_QUOTES, 'UTF-8');

            echo "<div class='message'>";
            echo "<span class='nickname'>" . $nickname . ":</span> " . $content . "<br>";
            echo "<span class='time'>" . $time . "</span>";
            echo "<div class='options'>";
            echo "<form method='POST' style='display:inline;'>
                    <input type='hidden' name='content' value='$content'>
                    <input type='hidden' name='nickname' value='$nickname'>
                    <input type='hidden' name='time' value='$time'>
                    <input type='submit' name='delete' value='Elimina'>
                  </form>";
            echo "<form method='POST' style='display:inline;'>
                    <input type='hidden' name='content' value='$content'>
                    <input type='hidden' name='nickname' value='$nickname'>
                    <input type='hidden' name='time' value='$time'>
                    <input type='text' name='new_content' value='$content'>
                    <input type='submit' name='edit' value='Modifica'>
                  </form>";
            echo "</div>"; // close options
            echo "</div>"; // close message
        }
    } else {
        echo "Nessun messaggio presente.";
    }
}

$conn->close();
?>
