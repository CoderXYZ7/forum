<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    die("Accesso non autorizzato.");
}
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

// Recupera i messaggi dal database
$sql = "SELECT content, nickname, time FROM chat1 ORDER BY time DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Visualizza i messaggi
    while ($row = $result->fetch_assoc()) {
        echo "<div class='message'>";
        echo "<span class='nickname'>" . $row["nickname"] . ":</span> " . $row["content"] . "<br>";
        echo "<span class='time'>" . $row["time"] . "</span>";
        echo "</div>";
    }
} else {
    echo "Nessun messaggio presente.";
}

// Chiudi la connessione
$conn->close();
?>
