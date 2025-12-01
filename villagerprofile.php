<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connection.php');

// Check if the user is logged in and is a villager
if (!isset($_SESSION['email']) || !isset($_SESSION['villager_id'])) {
    header("Location: login.php");
    exit;
}

// Retrieve the villager's details from the database
$villager_id = $_SESSION['villager_id'];
$stmt = $conn->prepare("SELECT * FROM villagers WHERE villager_id = ?");
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

$stmt->bind_param("s", $villager_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $villager = $result->fetch_assoc();
} else {
    echo "Villager not found.";
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villager Profile</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(45deg, #ff6f61, #ffcc00);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .profile-container {
            width: 90%;
            max-width: 700px;
            padding: 20px;
            border-radius: 15px;
            background-color: #fff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1s ease-out;
            text-align: center;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 5px solid #ffcc00;
        }

        h1 {
            font-size: 36px;
            color: #ff6f61;
            margin-bottom: 10px;
            animation: colorPulse 2s infinite;
        }

        h2 {
            font-size: 28px;
            color: #333;
        }

        .profile-info p {
            margin: 10px 0;
            font-size: 18px;
            color: #555;
        }

        .logout-button {
            padding: 12px 25px;
            background-color: #ff6f61;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        .logout-button:hover {
            background-color: #ffcc00;
            color: #333;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes colorPulse {
            0% { color: #ff6f61; }
            50% { color: #ffcc00; }
            100% { color: #ff6f61; }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Villager Profile</h1>
        <div class="profile-info">
            <img src="<?php echo htmlspecialchars($villager['photo']); ?>" alt="Profile Photo" class="profile-photo">
            <h2><?php echo htmlspecialchars($villager['name']); ?></h2>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($villager['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($villager['phone']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($villager['address']); ?></p>
            <p><strong>Village:</strong> <?php echo htmlspecialchars($villager['village']); ?></p>
            <p><strong>Road:</strong> <?php echo htmlspecialchars($villager['road']); ?></p>
            <p><strong>Taluk:</strong> <?php echo htmlspecialchars($villager['taluk']); ?></p>
            <p><strong>District:</strong> <?php echo htmlspecialchars($villager['district']); ?></p>
            <p><strong>Aadhaar:</strong> <?php echo htmlspecialchars($villager['aadhaar']); ?></p>
            <p><strong>House Door:</strong> <?php echo htmlspecialchars($villager['house_door']); ?></p>
            <p><strong>Water Line Code:</strong> <?php echo htmlspecialchars($villager['water_line_code']); ?></p>
            <p><strong>Village Code:</strong> <?php echo htmlspecialchars($villager['village_code']); ?></p>
        </div>
        <a href="logout.php" class="logout-button">Logout</a>
    </div>
</body>
</html>
