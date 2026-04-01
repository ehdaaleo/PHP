<?php
$file = fopen("registration_data.txt", "r");
$data = [];

if ($file) {
    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        if (!empty($line)) {
            $parts = explode(":", $line, 2);
            if (count($parts) == 2) {
                $key = trim($parts[0]);
                $value = trim($parts[1]);
                $data[$key] = $value;
            }
        }
    }
    fclose($file);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>thanks for registering</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .info-table th, .info-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .info-table th {
            background-color: #4CAF50;
            color: white;
            width: 150px;
        }
        .info-table tr:hover {
            background-color: #f5f5f5;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #4CAF50;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Thank You for Registering!</h1>
    
    <?php if (!empty($data)): ?>
        <table class="info-table">
            <tr>
                <th>First Name</th>
                <td><?php echo htmlspecialchars($data['First Name'] ?? ''); ?></td>
            </tr>
            <tr>
                <th>Last Name</th>
                <td><?php echo htmlspecialchars($data['Last Name'] ?? ''); ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo htmlspecialchars($data['Address'] ?? ''); ?></td>
            </tr>
            <tr>
                <th>Country</th>
                <td><?php echo htmlspecialchars(ucfirst($data['Country'] ?? '')); ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?php echo htmlspecialchars(ucfirst($data['Gender'] ?? '')); ?></td>
            </tr>
            <tr>
                <th>Skills</th>
                <td><?php echo htmlspecialchars($data['Skills'] ?? ''); ?></td>
            </tr>
            <tr>
                <th>Username</th>
                <td><?php echo htmlspecialchars($data['Username'] ?? ''); ?></td>
            </tr>
            <tr>
                <th>Department</th>
                <td><?php echo htmlspecialchars(ucfirst($data['Department'] ?? '')); ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: #666;">No registration data found.</p>
    <?php endif; ?>
    
    <a href="registeration.php" class="back-link">← Back to Registration Form</a>
</body>
</html>