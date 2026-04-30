<?php
    use App\Models\User;
    $userModel = new User();
    $userId = $_GET['id'] ?? null;
    if ($userId) {
        $userData = $userModel->getById($userId);
    } else {
        die("User ID not found.");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap/5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>User Details</h1>
        <?php if ($userData): ?>
        <table class="table">
            <tr>
                <th>ID</th>
                <td><?php echo $userData['id']; ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?php echo $userData['name']; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $userData['email']; ?></td>
            </tr>
        </table>
        <?php else: ?>
        <p>User not found.</p>
        <?php endif; ?>
    </div>
</body>
</html>