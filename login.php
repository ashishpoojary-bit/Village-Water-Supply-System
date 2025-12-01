<?php
session_start();
include('connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    
    // Check if the password field exists and is not empty
    if (isset($_POST['password']) && !empty($_POST['password'])) {
        $password = $_POST['password'];
    } else {
        echo "Password is required.";
        exit;
    }

    // Check if the email and password match the fixed admin credentials
    if ($email === 'suvarnaashish778@gmail.com' && $password === 'admin') {
        $_SESSION['email'] = $email;
        header("Location: admindashboard.php");
        exit;
    } else {
        // Prepare the SQL statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM login WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            // Check if the hashed password matches the entered password
            if (password_verify($password, $row['password'])) {
                $_SESSION['email'] = $email;

                // Check if the user is a staff member
                $stmt_staff = $conn->prepare("SELECT * FROM staff WHERE email = ?");
                $stmt_staff->bind_param("s", $email);
                $stmt_staff->execute();
                $result_staff = $stmt_staff->get_result();

                if ($result_staff->num_rows == 1) {
                    // Staff user: Redirect to profile.php
                    $_SESSION['staff_id'] = $result_staff->fetch_assoc()['staff_id']; // Assuming staff_id exists
                    header("Location: profile.php");
                    exit;
                } else {
                    // If not staff, check if the user is a villager
                    $stmt_villager = $conn->prepare("SELECT * FROM villagers WHERE email = ?");
                    $stmt_villager->bind_param("s", $email);
                    $stmt_villager->execute();
                    $result_villager = $stmt_villager->get_result();

                    if ($result_villager->num_rows == 1) {
                        // Villager user: Redirect to villagerprofile.php
                        $_SESSION['villager_id'] = $result_villager->fetch_assoc()['villager_id']; // Assuming villager_id exists
                        header("Location: villagerprofile.php");
                        exit;
                    } else {
                        echo "Invalid email or password.";
                    }
                }
            } else {
                echo "Invalid email or password.";
            }
        } else {
            echo "Invalid email or password.";
        }

        $stmt->close();
    }
}

$conn->close();
?>
