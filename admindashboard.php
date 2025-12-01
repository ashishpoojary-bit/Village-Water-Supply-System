<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style2.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="dashboard-container">
        <h2>Admin Dashboard</h2>
        <div class="tabs">
            <button class="tab-link" onclick="openTab(event, 'staffRegister')">Staff Register</button>
            <button class="tab-link" onclick="openTab(event, 'villagersRegister')">Villagers Register</button>
            <button class="tab-link" onclick="openTab(event, 'staffRecords')">Staff Record View</button>
            <button class="tab-link" onclick="openTab(event, 'villagerRecords')">Villager Record View</button>
            <button class="tab-link" onclick="openTab(event, 'setAmount')">Set Amount per KL Liter</button>
        </div>

        <div id="staffRegister" class="tab-content">
            <h3>Staff Registration</h3>
            <form id="staffForm" action="staff_register.php" method="post" enctype="multipart/form-data">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email" required>

                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" placeholder="Phone Number" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" placeholder="Address" required>

                <label for="aadhaar">Aadhaar Number:</label>
                <input type="text" id="aadhaar" name="aadhaar" placeholder="Aadhaar Number" required>

                <label for="village_authority">Village Authority:</label>
                <input type="text" id="village_authority" name="village_authority" placeholder="Village Authority" required>

                <label for="village_code">Village Code:</label>
                <input type="text" id="village_code" name="village_code" placeholder="Village Code" required>

                <label for="photo">Insert Photo:</label>
                <input type="file" id="photo" name="photo" accept="image/*" required>

                <button type="submit">Register Staff</button>
            </form>
        </div>

        <div id="villagersRegister" class="tab-content">
            <h3>Villagers Registration</h3>
            <form action="villager_register.php" method="post" enctype="multipart/form-data">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email" required>

                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" placeholder="Phone Number" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" placeholder="Address" required>

                <label for="village">Village:</label>
                <input type="text" id="village" name="village" placeholder="Village" required>

                <label for="road">Road:</label>
                <input type="text" id="road" name="road" placeholder="Road" required>

                <label for="taluk">Taluk:</label>
                <input type="text" id="taluk" name="taluk" placeholder="Taluk" required>

                <label for="district">District:</label>
                <input type="text" id="district" name="district" placeholder="District" required>

                <label for="aadhaar">Aadhaar Number:</label>
                <input type="text" id="aadhaar" name="aadhaar" placeholder="Aadhaar Number" required>

                <label for="house_door">House Door Number:</label>
                <input type="text" id="house_door" name="house_door" placeholder="House Door Number" required>

                <label for="water_line_code">Water Line Code:</label>
                <input type="text" id="water_line_code" name="water_line_code" placeholder="Water Line Code" required>

                <label for="village_code">Village Code:</label>
                <input type="text" id="village_code" name="village_code" placeholder="Village Code" required>

                <label for="photo">Insert Photo:</label>
                <input type="file" id="photo" name="photo" accept="image/*" required>

                <button type="submit">Register Villager</button>
            </form>
        </div>

        <div id="staffRecords" class="tab-content">
            <h3>Staff Records</h3>
            <div id="staffTableContainer">
                <iframe src="staff_records.php" style="border:none; width:100%; height:600px;"></iframe>
            </div>
        </div>

        <div id="villagerRecords" class="tab-content">
            <h3>Villager Records</h3>
            <div id="villagerTableContainer">
                <iframe src="villager_records.php" style="border:none; width:100%; height:600px;"></iframe>
            </div>
        </div>

        <div id="setAmount" class="tab-content">
            <h3>Set Amount per KL Liter</h3>
            <form action="set_amount.php" method="post">
                <label for="kl_liter">Set KL Liter:</label>
                <input type="text" id="kl_liter" name="kl_liter" placeholder="Set KL Liter" required>

                <label for="amount">Set Amount:</label>
                <input type="text" id="amount" name="amount" placeholder="Set Amount in Rs" required>

                <button type="submit">Set Amount</button>
            </form>
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
</body>

</html>
