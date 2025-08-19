<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // You can add your email sending logic here
    // For now, we'll just redirect back with a success message
    
    // Redirect back to the contact section with a success message
    header("Location: index1.php#contact?status=success");
    exit();
}
?> 