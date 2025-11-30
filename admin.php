<?php
require_once 'db.php';
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true || $_SESSION["username"] !== 'admin') {
    die("Access denied. Admins only.");
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["delete"])) {
        $id = $_POST["id"];
        $stmt = $db->prepare("DELETE FROM messages WHERE id = :id");
        if ($stmt->execute([':id' => $id])) {
            $message = "Message deleted successfully.";
        } else {
            $message = "Error deleting message.";
        }
    } elseif (isset($_POST["edit"])) {
        $id = $_POST["id"];
        $new_content = trim($_POST["new_content"]);
        if (!empty($new_content)) {
            $stmt = $db->prepare("UPDATE messages SET content = :content WHERE id = :id");
            if ($stmt->execute([':content' => $new_content, ':id' => $id])) {
                $message = "Message updated successfully.";
            } else {
                $message = "Error updating message.";
            }
        }
    }
}

$stmt = $db->query("SELECT * FROM messages ORDER BY timestamp DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-options {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }
        .admin-options form {
            display: inline-flex;
            gap: 5px;
        }
        .edit-input {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        .btn-delete {
            background-color: #d9534f;
            color: white;
        }
        .btn-edit {
            background-color: #f0ad4e;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Admin Panel</h1>
            <a href="chat.php" class="btn btn-logout">Back to Chat</a>
        </div>
        <div class="chat-container">
            <?php if ($message): ?>
                <p class="success"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            
            <div class="chat-messages">
                <?php foreach ($messages as $msg): ?>
                    <div class="message">
                        <span class="nickname"><?php echo htmlspecialchars($msg['username']); ?>:</span>
                        <span class="content"><?php echo htmlspecialchars($msg['content']); ?></span>
                        <br>
                        <span class="time"><?php echo $msg['timestamp']; ?></span>
                        
                        <div class="admin-options">
                            <form method="POST" onsubmit="return confirm('Are you sure?');">
                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                <button type="submit" name="delete" class="btn btn-sm btn-delete">Delete</button>
                            </form>
                            
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                <input type="text" name="new_content" class="edit-input" value="<?php echo htmlspecialchars($msg['content']); ?>" required>
                                <button type="submit" name="edit" class="btn btn-sm btn-edit">Edit</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
