<?php
session_start();
include('connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $aadhaar = $_POST['aadhaar'];
    $village_authority = $_POST['village_authority'];
    $village_code = $_POST['village_code'];

    // Validation for phone number (10 digits), email format, and aadhaar number (12 digits)
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo "Invalid phone number. It must be 10 digits.";
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit();
    }
    if (!preg_match('/^[0-9]{12}$/', $aadhaar)) {
        echo "Invalid Aadhaar number. It must be 12 digits.";
        exit();
    }

    // Generate a unique 5-digit verification code
    $staff_verification_code = rand(10000, 99999);

    // File upload handling
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["photo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is an actual image or fake image
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["photo"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            // Insert into database if file upload was successful
            $insert_sql = "INSERT INTO staff (name, email, phone, address, aadhaar, village_authority, village_code, photo, verification_code)
                           VALUES ('$name', '$email', '$phone', '$address', '$aadhaar', '$village_authority', '$village_code', '$targetFile', '$staff_verification_code')";

            if ($conn->query($insert_sql) === TRUE) {
                echo "New record created successfully";
                header("Location: admindashboard.php"); // Redirect to dashboard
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
