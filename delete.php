<?php
session_start();
include 'config.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['user_id'];

// Ideally, this should be a POST request for security and user confirmation
// For this simple example, we'll proceed with GET to demonstrate functionality
// but in a real application, a confirmation step would be crucial.

$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

// Destroy session after deleting account
session_destroy();

header("Location: index.php");
exit;
?>