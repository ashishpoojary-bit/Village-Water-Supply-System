<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $villager_id = $_POST['villager_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $village = $_POST['village'];
    $road = $_POST['road'];
    $taluk = $_POST['taluk'];
    $district = $_POST['district'];
    $aadhaar = $_POST['aadhaar'];
    $house_door = $_POST['house_door'];
    $water_line_code = $_POST['water_line_code'];
    $village_code = $_POST['village_code'];
    $current_photo = $_POST['current_photo'];
    
    // Handle the photo upload
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES['photo']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file is a real image
        $check = getimagesize($_FILES['photo']['tmp_name']);
        if ($check === false) {
            echo json_encode(['success' => false, 'message' => 'File is not an image.']);
            exit;
        }

        // Check file size (limit to 5MB)
        if ($_FILES['photo']['size'] > 5000000) {
            echo json_encode(['success' => false, 'message' => 'Sorry, your file is too large.']);
            exit;
        }

        // Allow only certain formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo json_encode(['success' => false, 'message' => 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.']);
            exit;
        }

        // Upload the file
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            echo json_encode(['success' => false, 'message' => 'Sorry, there was an error uploading your file.']);
            exit;
        }
    } else {
        $target_file = $current_photo;
    }

    // Update record
    $query = "UPDATE villagers SET 
                name='$name', 
                email='$email', 
                phone='$phone', 
                address='$address', 
                village='$village', 
                road='$road', 
                taluk='$taluk', 
                district='$district', 
                aadhaar='$aadhaar', 
                house_door='$house_door', 
                water_line_code='$water_line_code', 
                village_code='$village_code', 
                photo='$target_file' 
              WHERE villager_id='$villager_id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating record: ' . mysqli_error($conn)]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $villager_id = $data['villager_id'];

    // Delete record
    $query = "DELETE FROM villagers WHERE villager_id='$villager_id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting record: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>
