<?php
require 'includes/config.php'; // $pdo connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Simple validation
    if (empty($name) || empty($email) || empty($message)) {
        header("Location: index.php?error=empty_fields#contact");
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?error=invalid_email#contact");
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO messages (name, email, message)
            VALUES (:name, :email, :message)
        ");
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':message' => $message
        ]);

        // Redirect to success page
        header("Location: contact_success.php");
        exit;

    } catch (PDOException $e) {
        error_log("Contact Form Error: " . $e->getMessage());
        header("Location: index.php?error=server_error#contact");
        exit;
    }
}
header("Location: index.php");
exit;
