<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Read credentials from the users.txt file
    $users = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Verify user credentials
    foreach ($users as $user) {
        list($storedUsername, $storedPassword) = explode(":", $user);
        if ($username == $storedUsername && $password == $storedPassword) {
            $_SESSION["logged_in"] = true;
            $_SESSION["username"] = $username; // Store the username in the session
            header("Location: chat.php");
            exit;
        }
    }

    $error = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Login</h1>
        </header>
        <div class="chat-container">
            <?php
            if (isset($_POST['login'])) {
                $username = $_POST['username'];
                $password = $_POST['password'];

                // Simple authentication check
                if ($username === 'admin' && $password === 'password') {
                    echo '<p class="success">Login successful!</p>';
                } else {
                    echo '<p class="error">Invalid username or password.</p>';
                }
            }
            ?>
            <form action="login.php" method="post">
                <div class="chat-input">
                    <label for="username">Username:</label>
                    <input type="text" name="username" id="username" class="input-box" required>
                </div>
                <div class="chat-input">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" class="input-box" required>
                </div>
                <button type="submit" name="login" class="btn btn-send">Login</button>
            </form>
            <p>Non hai un account? <a href="register.php">Registrati</a></p>
        </div>
    </div>
</body>
</html>
