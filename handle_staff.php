<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'save') {
            // Save edited data
            $staff_id = $_POST['staff_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];
            $aadhaar = $_POST['aadhaar'];
            $village_authority = $_POST['village_authority'];
            $village_code = $_POST['village_code'];
            $photo = $_FILES['photo'];

            // Handle file upload
            if ($photo['name']) {
                $photo_path = 'uploads/' . basename($photo['name']);
                move_uploaded_file($photo['tmp_name'], $photo_path);
            } else {
                $photo_path = $_POST['current_photo'];
            }

            $query = "UPDATE staff SET name=?, email=?, phone=?, address=?, aadhaar=?, village_authority=?, village_code=?, photo=? WHERE staff_id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssssssssi", $name, $email, $phone, $address, $aadhaar, $village_authority, $village_code, $photo_path, $staff_id);
            if ($stmt->execute()) {
                echo "Record updated successfully";
            } else {
                echo "Error updating record: " . $stmt->error;
            }
            $stmt->close();
        } elseif ($_POST['action'] === 'delete') {
            // Delete record
            $staff_id = $_POST['staff_id'];

            $query = "DELETE FROM staff WHERE staff_id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $staff_id);
            if ($stmt->execute()) {
                echo "Record deleted successfully";
            } else {
                echo "Error deleting record: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>
