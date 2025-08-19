<?php
// Save as view_images.php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'image_upload_db';

$conn = new mysqli($host, $user, $pass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Delete Request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $conn->query("SELECT image_path FROM images WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imagePath = $row['image_path'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $conn->query("DELETE FROM images WHERE id = $id");
        echo "<p style='color: green;'>Image deleted successfully!</p>";
    }
}

// Handle Edit Request
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM images WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imageName = $row['image_name'];
        $imagePath = $row['image_path'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Images</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            justify-content: center;
        }

        .grid-item {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            position: relative;
        }

        .grid-item img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .actions {
            margin-top: 10px;
        }

        .edit-link, .delete-link {
            display: inline-block;
            margin: 5px;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .edit-link {
            background-color: #007bff;
            color: white;
        }

        .delete-link {
            background-color: #dc3545;
            color: white;
        }

        .edit-link:hover {
            background-color: #0056b3;
        }

        .delete-link:hover {
            background-color: #c82333;
        }

        .edit-form {
            text-align: center;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 20px auto;
        }

        .edit-form input[type="file"] {
            margin: 10px 0;
        }

        .edit-form button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .edit-form button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h2>Uploaded Images</h2>

<?php
// Show Edit Form
if (isset($imageName)) {
    echo "<div class='edit-form'>";
    echo "<h3>Edit Image: $imageName</h3>";
    echo "<form action='edit_image.php' method='POST' enctype='multipart/form-data'>";
    echo "<input type='hidden' name='id' value='$id'>";
    echo "<input type='file' name='image' required>";
    echo "<button type='submit' name='submit'>Update Image</button>";
    echo "</form>";
    echo "</div>";
}

// Fetch and display images
$sql = "SELECT * FROM images";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<div class='grid-container'>";
    while ($row = $result->fetch_assoc()) {
        echo "<div class='grid-item'>";
        echo "<img src='" . $row['image_path'] . "' alt='" . $row['image_name'] . "'>";
        echo "<div class='actions'>";
        echo "<a href='view_images.php?edit=" . $row['id'] . "' class='edit-link'>Edit</a>";
        echo "<a href='view_images.php?delete=" . $row['id'] . "' class='delete-link'>Delete</a>";
        echo "</div>";
        echo "</div>";
    }
    echo "</div>";
} else {
    echo "<p style='text-align: center;'>No images found.</p>";
}

$conn->close();
?>
</body>
</html>
