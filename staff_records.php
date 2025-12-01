<?php
include 'connection.php';

// Fetch staff records from the database
$query = "SELECT * FROM staff";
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
    <title>Staff Records</title>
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
        }

        .table-container {
            margin: 20px auto;
            max-width: 1200px;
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
            margin-right: 10px;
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
    </style>
</head>
<body>
    <div class="table-container">
        <h2>Staff Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Staff ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Aadhaar</th>
                    <th>Village Authority</th>
                    <th>Village Code</th>
                    <th>Photo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr onclick="highlightRow(this)" ondblclick="showEditForm(this)">
                        <td><?php echo htmlspecialchars($row['staff_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><?php echo htmlspecialchars($row['aadhaar']); ?></td>
                        <td><?php echo htmlspecialchars($row['village_authority']); ?></td>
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
            <span class="close" onclick="hideEditForm()">&times;</span>
            <form id="editForm" enctype="multipart/form-data">
                <input type="hidden" id="editStaffId" name="staff_id">
                <label for="editName">Name</label>
                <input type="text" id="editName" name="name">
                <label for="editEmail">Email</label>
                <input type="email" id="editEmail" name="email">
                <label for="editPhone">Phone</label>
                <input type="text" id="editPhone" name="phone">
                <label for="editAddress">Address</label>
                <input type="text" id="editAddress" name="address">
                <label for="editAadhaar">Aadhaar</label>
                <input type="text" id="editAadhaar" name="aadhaar">
                <label for="editAuthority">Authority</label>
                <input type="text" id="editAuthority" name="village_authority">
                <label for="editVillagecode">Village Code</label>
                <input type="text" id="editVillagecode" name="village_code">
                <input type="hidden" id="currentPhoto" name="current_photo">
                <label for="editPhoto">Photo</label>
                <input type="file" id="editPhoto" name="photo">
                <button type="button" class="save-button" onclick="saveEdit()">Save</button>
                <button type="button" class="delete-button" onclick="deleteRecord()">Delete</button>
                <button type="button" class="back-button" onclick="hideEditForm()">Back</button>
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
            document.getElementById('editStaffId').value = cells[0].textContent;
            document.getElementById('editName').value = cells[1].textContent;
            document.getElementById('editEmail').value = cells[2].textContent;
            document.getElementById('editPhone').value = cells[3].textContent;
            document.getElementById('editAddress').value = cells[4].textContent;
            document.getElementById('editAadhaar').value = cells[5].textContent;
            document.getElementById('editAuthority').value = cells[6].textContent;
            document.getElementById('editVillagecode').value = cells[7].textContent;
            document.getElementById('currentPhoto').value = cells[8].querySelector('img').src.split('/').pop();
        }

        function hideEditForm() {
            const modal = document.getElementById('editModal');
            modal.style.display = 'none';
        }

        function saveEdit() {
            const form = document.getElementById('editForm');
            const formData = new FormData(form);
            formData.append('action', 'save');

            fetch('handle_staff.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload(); // Reload the page to reflect changes
            })
            .catch(error => console.error('Error:', error));
        }

        function deleteRecord() {
            const staffId = document.getElementById('editStaffId').value;
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('handle_staff.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'action=delete&staff_id=' + staffId
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    location.reload(); // Reload the page to reflect changes
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>
