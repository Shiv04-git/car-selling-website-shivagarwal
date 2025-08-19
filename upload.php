<?php
// Save as upload.php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'image_upload_db';

// Step 1: Connect to the database
$conn = new mysqli($host, $user, $pass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Check if the form was submitted
if (isset($_POST['submit'])) {
    $image = $_FILES['image'];
    $imageName = $image['name'];
    $imageTmpName = $image['tmp_name'];
    $imageError = $image['error'];

    if ($imageError === 0) {
        $imageExt = pathinfo($imageName, PATHINFO_EXTENSION);
        $imageExtLower = strtolower($imageExt);
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageExtLower, $allowedExts)) {
            $newImageName = uniqid('', true) . "." . $imageExtLower;
            $imageDestination = 'uploads/' . $newImageName;

            if (move_uploaded_file($imageTmpName, $imageDestination)) {
                $sql = "INSERT INTO images (image_name, image_path) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $imageName, $imageDestination);
                $stmt->execute();

                echo "Image uploaded successfully! <a href='index.html'>Go Back</a>";
            } else {
                echo "Failed to move uploaded file.";
            }
        } else {
            echo "Invalid file type.";
        }
    } else {
        echo "Error uploading file.";
    }
}
?>
