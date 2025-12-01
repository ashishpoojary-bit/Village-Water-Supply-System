<?php
include 'connection.php';

// Get village code from query parameters
$village_code = isset($_GET['village_code']) ? $_GET['village_code'] : '';

// Fetch villagers based on village code
$query = "SELECT * FROM villagers WHERE village_code='$village_code'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villager Records</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #e5a205;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        .table-container {
            overflow-x: auto;
            margin: 20px auto;
            max-width: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h2>Villager Records for Village Code: <?php echo htmlspecialchars($village_code); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Villager ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Village</th>
                    <th>Road</th>
                    <th>Taluk</th>
                    <th>District</th>
                    <th>Aadhaar</th>
                    <th>House Door</th>
                    <th>Water Line Code</th>
                    <th>Village Code</th>
                    <th>Photo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['villager_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><?php echo htmlspecialchars($row['village']); ?></td>
                        <td><?php echo htmlspecialchars($row['road']); ?></td>
                        <td><?php echo htmlspecialchars($row['taluk']); ?></td>
                        <td><?php echo htmlspecialchars($row['district']); ?></td>
                        <td><?php echo htmlspecialchars($row['aadhaar']); ?></td>
                        <td><?php echo htmlspecialchars($row['house_door']); ?></td>
                        <td><?php echo htmlspecialchars($row['water_line_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['village_code']); ?></td>
                        <td><img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" alt="Photo" width="50"></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
