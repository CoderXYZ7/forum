<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    die("Accesso non autorizzato.");
}

$nickname = $_SESSION["username"];
$content = $_POST["content"];

// Connessione al database
$servername = "tmhome.tplinkdns.com";
$username = "chatuser";
$password = "chatpsw";
$dbname = "chat";
$port = "11506";
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Verifica della connessione
if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$sql = "INSERT INTO chat1 (content, nickname, time) VALUES ('$content', '$nickname', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "Messaggio inviato correttamente.";
} else {
    echo "Errore: " . $sql . "<br>" . $conn->error;
}

// Chiudi la connessione
$conn->close();
?>
