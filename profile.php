<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php'; // Include Twilio's library

use Twilio\Rest\Client;

// Database connection
include 'connection.php';
session_start();

$email = $_SESSION['email'];

if (!$email) {
    die('No email in session. Please log in again.');
}

// Fetch staff data
$query = "SELECT * FROM staff WHERE email='$email'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}

$staff = mysqli_fetch_assoc($result);

if (!$staff) {
    die('Staff not found.');
}

$staff_village_code = $staff['village_code'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $waterLineCode = $_POST['waterLineCode'];
    $duration = $_POST['duration'];

    if ($waterLineCode && $duration) {
        // Fetch villagers based on water line code
        $villagerQuery = "SELECT phone FROM villagers WHERE water_line_code='$waterLineCode'";
        $villagerResult = mysqli_query($conn, $villagerQuery);

        if (!$villagerResult) {
            die('Query failed: ' . mysqli_error($conn));
        }

        $villagerPhones = [];
        while ($row = mysqli_fetch_assoc($villagerResult)) {
            $villagerPhones[] = $row['phone'];
        }

        // Prepare the message
        $message = "Alert: Water supply to your home for $waterLineCode in village $staff_village_code is now ON. Water will flow for the next $duration.";

        // Twilio credentials
        $sid = '************************';
        $token = '****************************';
        $twilioNumber = '*************************';

        $client = new Client($sid, $token);

        // Send SMS to each villager
        foreach ($villagerPhones as $phone) {
            try {
                $client->messages->create(
                    $phone,
                    [
                        'from' => $twilioNumber,
                        'body' => $message,
                    ]
                );
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
        }

        echo "SMS sent successfully!";
    } else {
        echo "Please provide both water line code and duration.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile</title>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(100%); }
            to { opacity: 1; transform: translateX(0); }
        }

        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: url('pf-s112-pa-603-01.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            animation: fadeIn 1s ease-out; /* Apply fade-in animation */
        }

        .profile-container {
            width: 80%;
            max-width: 900px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 20px;
            text-align: center;
            animation: fadeIn 1s ease-out;
        }

        .profile-header {
            margin-bottom: 20px;
        }

        .profile-header img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .profile-header img:hover {
            transform: scale(1.05);
        }

        .profile-header h2 {
            margin: 10px 0;
            font-size: 28px;
            color: #333;
        }

        .profile-table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
            animation: fadeIn 1s ease-out;
        }

        .profile-table th, .profile-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            transition: background-color 0.3s ease;
        }

        .profile-table th {
            background-color: #3498db;
            color: #fff;
        }

        .profile-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .profile-table tr:hover {
            background-color: #f1f1f1;
        }

        .button-container {
            display: flex;
            justify-content: flex-start;
            margin-top: 20px;
        }

        .button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #3498db;
            color: #fff;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            margin-right: 20px;
            width: 220px;
        }

        .button:hover {
            background-color: #2980b9;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .activate-container {
            margin-top: 30px;
            padding: 20px;
            border: 2px solid #3498db;
            border-radius: 10px;
            background-color: #f9f9f9;
            display: none;
            flex-direction: column;
            align-items: flex-start;
            animation: slideIn 0.5s ease-out; /* Slide-in animation */
        }

        .activate-container h3 {
            margin-top: 0;
            color: #3498db;
        }

        .activate-container form {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .activate-container .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            width: 100%;
        }

        .activate-container label {
            margin-right: 10px;
            font-weight: bold;
            width: 150px;
            text-align: right;
        }

        .activate-container input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            flex: 1;
            max-width: 400px;
            transition: border-color 0.3s ease;
        }

        .activate-container input:focus {
            border-color: #3498db;
        }

        .activate-container .send-sms-button {
            background-color: #e74c3c;
        }

        .activate-container .send-sms-button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <img src="uploads/<?php echo htmlspecialchars($staff['photo']); ?>" alt="Profile Photo">
            <h2><?php echo htmlspecialchars($staff['name']); ?></h2>
        </div>
        <table class="profile-table">
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($staff['email']); ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo htmlspecialchars($staff['phone']); ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo htmlspecialchars($staff['address']); ?></td>
            </tr>
            <tr>
                <th>Aadhaar</th>
                <td><?php echo htmlspecialchars($staff['aadhaar']); ?></td>
            </tr>
            <tr>
                <th>Village Authority</th>
                <td><?php echo htmlspecialchars($staff['village_authority']); ?></td>
            </tr>
            <tr>
                <th>Village Code</th>
                <td><?php echo htmlspecialchars($staff['village_code']); ?></td>
            </tr>
        </table>
        <div class="button-container">
            <a href="villagers.php?village_code=<?php echo urlencode($staff_village_code); ?>" class="button">My Villagers Data</a>
            <button class="button" onclick="showActivateForm()">Activate Water Supply</button>
        </div>
        <div class="activate-container" id="activateContainer">
            <h3>Activate Water Supply</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="waterLineCode">Water Line Code:</label>
                    <input type="text" id="waterLineCode" name="waterLineCode" placeholder="Enter Water Line Code" required>
                </div>
                <div class="form-group">
                    <label for="duration">Duration:</label>
                    <input type="text" id="duration" name="duration" placeholder="Enter Duration" required>
                </div>
                <button type="submit" class="button send-sms-button">Send SMS</button>
            </form>
        </div>
    </div>

    <script>
        function showActivateForm() {
            const activateContainer = document.getElementById('activateContainer');
            activateContainer.style.display = 'flex';
        }
    </script>
</body>
</html>

<?php
mysqli_close($conn);
?>
