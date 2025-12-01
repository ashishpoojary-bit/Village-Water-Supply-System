<?php
include 'connection.php';

// Query to fetch villagers' records
$query = "SELECT * FROM villagers";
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
    
    
    <link rel="stylesheet" href="style2.css">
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

        .highlight {
            background-color: #0de4264d;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #f9f9f9;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #ddd;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-content input {
            width: calc(100% - 20px);
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .modal-content button {
            padding: 10px 15px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .save-button {
            background-color: #3498db;
            color: white;
        }

        .delete-button {
            background-color: #e74c3c;
            color: white;
        }

        .back-button {
            background-color: #95a5a6;
            color: white;
        }

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h2>Villager Records</h2>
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
                    <tr onclick="highlightRow(this)" ondblclick="showEditForm(this)">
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

    <!-- The Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <form id="editForm" enctype="multipart/form-data">
                <input type="hidden" id="editVillagerId" name="villager_id">
                <label for="editName">Name</label>
                <input type="text" id="editName" name="name">
                <label for="editEmail">Email</label>
                <input type="email" id="editEmail" name="email">
                <label for="editPhone">Phone</label>
                <input type="text" id="editPhone" name="phone">
                <label for="editAddress">Address</label>
                <input type="text" id="editAddress" name="address">
                <label for="editVillage">Village</label>
                <input type="text" id="editVillage" name="village">
                <label for="editRoad">Road</label>
                <input type="text" id="editRoad" name="road">
                <label for="editTaluk">Taluk</label>
                <input type="text" id="editTaluk" name="taluk">
                <label for="editDistrict">District</label>
                <input type="text" id="editDistrict" name="district">
                <label for="editAadhaar">Aadhaar</label>
                <input type="text" id="editAadhaar" name="aadhaar">
                <label for="editHouseDoor">House Door</label>
                <input type="text" id="editHouseDoor" name="house_door">
                <label for="editWaterLineCode">Water Line Code</label>
                <input type="text" id="editWaterLineCode" name="water_line_code">
                <label for="editVillageCode">Village Code</label>
                <input type="text" id="editVillageCode" name="village_code">
                <input type="hidden" id="currentPhoto" name="current_photo">
                <label for="editPhoto">Photo</label>
                <input type="file" id="editPhoto" name="photo">
                <div class="button-group">
                    <button type="button" class="save-button" onclick="saveEdit()">Save</button>
                    <button type="button" class="delete-button" onclick="deleteRecord()">Delete</button>
                    <button type="button" class="back-button" onclick="hideEditForm()">Back</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function highlightRow(row) {
            // Remove highlight from all rows
            const rows = document.querySelectorAll('tr');
            rows.forEach(r => r.classList.remove('highlight'));

            // Highlight the clicked row
            row.classList.add('highlight');
        }

        function showEditForm(row) {
            const modal = document.getElementById('editModal');
            modal.style.display = 'block';

            const cells = row.getElementsByTagName('td');
            document.getElementById('editVillagerId').value = cells[0].textContent;
            document.getElementById('editName').value = cells[1].textContent;
            document.getElementById('editEmail').value = cells[2].textContent;
            document.getElementById('editPhone').value = cells[3].textContent;
            document.getElementById('editAddress').value = cells[4].textContent;
            document.getElementById('editVillage').value = cells[5].textContent;
            document.getElementById('editRoad').value = cells[6].textContent;
            document.getElementById('editTaluk').value = cells[7].textContent;
            document.getElementById('editDistrict').value = cells[8].textContent;
            document.getElementById('editAadhaar').value = cells[9].textContent;
            document.getElementById('editHouseDoor').value = cells[10].textContent;
            document.getElementById('editWaterLineCode').value = cells[11].textContent;
            document.getElementById('editVillageCode').value = cells[12].textContent;
            document.getElementById('currentPhoto').value = cells[13].querySelector('img').src.split('/').pop();
        }

        function hideEditForm() {
            const modal = document.getElementById('editModal');
            modal.style.display = 'none';
        }

        function saveEdit() {
            const form = document.getElementById('editForm');
            const formData = new FormData(form);

            fetch('handle_villager.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Record updated successfully');
                    window.location.reload();
                } else {
                    alert('Error updating record: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function deleteRecord() {
            const villagerId = document.getElementById('editVillagerId').value;

            if (confirm('Are you sure you want to delete this record?')) {
                fetch('handle_villager.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        villager_id: villagerId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully');
                        window.location.reload();
                    } else {
                        alert('Error deleting record: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        }
    </script>
</body>
</html>
<?php
mysqli_close($conn);
?>
