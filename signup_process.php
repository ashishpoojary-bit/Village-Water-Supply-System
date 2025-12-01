<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['new-password'];
    $confirm_password = $_POST['confirm-password'];

    if ($password !== $confirm_password) {
        echo "Passwords do not match.";
        exit;
    }

    // Validate email and phone number against staff table
    $sql = "SELECT * FROM staff WHERE email='$email' AND phone='$phone'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Email and phone match in staff table, proceed with creating the user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO login (email, password) VALUES ('$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        // If not found in staff table, check the villagers table
        $sql = "SELECT * FROM villagers WHERE email='$email' AND phone='$phone'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            // Email and phone match in villagers table, proceed with creating the user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO login (email, password) VALUES ('$email', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                header("Location: index.php");
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Invalid email or phone number.";
        }
    }
}

$conn->close();
?>
