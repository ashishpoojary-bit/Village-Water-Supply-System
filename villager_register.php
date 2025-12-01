<?php
session_start();
include('connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure all required fields are present
    $villager_id = isset($_POST['villager_id']) ? $_POST['villager_id'] : '';
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $village = isset($_POST['village']) ? $_POST['village'] : '';
    $road = isset($_POST['road']) ? $_POST['road'] : '';
    $taluk = isset($_POST['taluk']) ? $_POST['taluk'] : '';
    $district = isset($_POST['district']) ? $_POST['district'] : '';
    $aadhaar = isset($_POST['aadhaar']) ? $_POST['aadhaar'] : '';
    $house_door = isset($_POST['house_door']) ? $_POST['house_door'] : '';
    $water_line_code = isset($_POST['water_line_code']) ? $_POST['water_line_code'] : '';
    $village_code = isset($_POST['village_code']) ? $_POST['village_code'] : '';

    // File upload handling
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["photo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is an actual image
    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Check if file already exists
    if (file_exists($targetFile)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["photo"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            // Insert into database if file upload was successful
            $insert_sql = "INSERT INTO villagers (villager_id, name, email, phone, address, village, road, taluk, district, aadhaar, house_door, photo, water_line_code, village_code)
                           VALUES ('$villager_id', '$name', '$email', '$phone', '$address', '$village', '$road', '$taluk', '$district', '$aadhaar', '$house_door', '$targetFile', '$water_line_code', '$village_code')";

            if ($conn->query($insert_sql) === TRUE) {
                echo "New record created successfully";
                header("Location: admindashboard.php"); // Redirect to dashboard
                exit(); // Ensure no further code is executed
            } else {
                echo "Error: " . $insert_sql . "<br>" . $conn->error;
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }

    $conn->close();
}
?>
