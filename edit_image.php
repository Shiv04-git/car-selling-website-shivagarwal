<?php
// Save as edit_image.php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'image_upload_db';

$conn = new mysqli($host, $user, $pass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $id = intval($_POST['id']);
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

            // Fetch the old image path to delete it
            $result = $conn->query("SELECT image_path FROM images WHERE id = $id");
            $row = $result->fetch_assoc();
            $oldImagePath = $row['image_path'];

            // Delete the old image
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Move the new image
            if (move_uploaded_file($imageTmpName, $imageDestination)) {
                $sql = "UPDATE images SET image_name = ?, image_path = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssi", $imageName, $imageDestination, $id);
                $stmt->execute();

                echo "Image updated successfully! <a href='view_images.php'>Go Back</a>";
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
