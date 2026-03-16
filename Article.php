<?php
session_start(); // Start the session to access user data

// Database connection settings
$servername = "localhost";
$username_db = "maestro";
$password_db = "database";
$dbname = "desserts";

// Create connection to MySQL database
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check if connection failed
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: Log-in Form.php");
    exit();
}

// Get username and email from session
$username = $_SESSION['username'];
$email = $_SESSION['email'] ?? '';

// Get user ID from the database using username
$user_query = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
$user_query->bind_param("s", $username);
$user_query->execute();
$user_result = $user_query->get_result();
$user_data = $user_result->fetch_assoc();
$user_id = $user_data['user_id'] ?? null;

// Get the current filename (used to match the article)
$filename = basename($_SERVER['SCRIPT_NAME']);

// Get article ID from the database using the filename
$article_query = $conn->prepare("SELECT article_id FROM articles WHERE filename = ?");
$article_query->bind_param("s", $filename);
$article_query->execute();
$article_result = $article_query->get_result();
$article_data = $article_result->fetch_assoc();
$article_id = $article_data['article_id'] ?? null;

// Handle comment submission from the form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $comment = trim($_POST['comment']);

    // Make sure user and article IDs exist and comment is not empty
    if ($user_id && $article_id && !empty($comment)) {
        // Insert comment into the database
        $stmt = $conn->prepare("INSERT INTO comments (article_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $article_id, $user_id, $comment);
        $stmt->execute();
    }
}

// Handle delete comment request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_comment'])) {
    $comment_id = $_POST['comment_id'] ?? null;

    // Only allow user to delete their own comment
    if ($comment_id && $user_id) {
        $del_stmt = $conn->prepare("DELETE FROM comments WHERE comment_id = ? AND user_id = ?");
        $del_stmt->bind_param("ii", $comment_id, $user_id);
        $del_stmt->execute();
    }
}

// Handle edit comment request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_comment'])) {
    $comment_id = $_POST['comment_id'] ?? null;
    $new_comment = trim($_POST['new_comment'] ?? '');

    // Make sure inputs are valid before updating the comment
    if ($comment_id && $user_id && $new_comment !== '') {
        $edit_stmt = $conn->prepare("UPDATE comments SET comment = ? WHERE comment_id = ? AND user_id = ?");
        $edit_stmt->bind_param("sii", $new_comment, $comment_id, $user_id);
        $edit_stmt->execute();
    }
}
?>
