<?php
require_once 'db.php';
session_start();

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    header("Location: chat.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Check if username exists
        $stmt = $db->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        
        if ($stmt->fetch()) {
            $error = "Username already taken.";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            if ($stmt->execute([':username' => $username, ':password' => $hashed_password])) {
                $success = "Registration successful! You can now <a href='login.php'>login</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Register</h1>
        </header>
        <div class="chat-container">
            <?php if ($error): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success"><?php echo $success; ?></p>
            <?php endif; ?>
            
            <?php if (empty($success)): ?>
            <form method="post" action="register.php">
                <div class="chat-input">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" class="input-box" required>
                </div>
                <div class="chat-input">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" class="input-box" required>
                </div>
                <button type="submit" class="btn btn-send">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
