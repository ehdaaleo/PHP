<?php
$userInfoFile = __DIR__ . '/userInfo.txt';

$fileContent = '';
if (file_exists($userInfoFile)) {
    $fileContent = file_get_contents($userInfoFile);
}
$users = [];
if (!empty($fileContent)) {
    $records = explode("\n\n", trim($fileContent));
    
    foreach ($records as $record) {
        if (empty(trim($record))) continue;
        
        $user = [];
        $lines = explode("\n", $record);
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            
            $parts = explode(":", $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $value = trim($parts[1]);
                $user[$key] = $value;
            }
        }
        
        if (!empty($user)) {
            $users[] = $user;
        }
    }
}


$users = array_reverse($users);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
        }

        .user-count {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-top: 10px;
        }

        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .user-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .user-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .profile-pic {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
            margin-right: 15px;
        }

        .profile-placeholder {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            margin-right: 15px;
        }

        .user-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .user-email {
            font-size: 13px;
            color: #888;
            margin-top: 3px;
        }

        .user-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 10px 12px;
            border-radius: 8px;
        }

        .info-label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        .room-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
        }

        .no-users {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .no-users h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .no-users p {
            color: #888;
            margin-bottom: 20px;
        }

        .btn-group {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #333;
            margin-left: 10px;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .timestamp {
            grid-column: span 2;
            text-align: center;
            font-size: 12px;
            color: #888;
            padding-top: 10px;
            border-top: 1px solid #f0f0f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Registered Users</h1>
            <p class="subtitle">All user registration data stored in userInfo.txt</p>
            <?php if (!empty($users)): ?>
                <span class="user-count">Total Users: <?php echo count($users); ?></span>
            <?php endif; ?>
        </div>

        <?php if (!empty($users)): ?>
            <div class="users-grid">
                <?php foreach ($users as $user): ?>
                    <div class="user-card">
                        <div class="user-header">
                            <?php if (!empty($user['Profile Picture'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($user['Profile Picture']); ?>" 
                                     alt="Profile Picture" 
                                     class="profile-pic"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="profile-placeholder" style="display: none;">
                                    <?php echo strtoupper(substr($user['First Name'] ?? 'U', 0, 1) . ($user['Last Name'] ?? '')[0]); ?>
                                </div>
                            <?php else: ?>
                                <div class="profile-placeholder">
                                    <?php echo strtoupper(substr($user['First Name'] ?? 'U', 0, 1) . substr($user['Last Name'] ?? '', 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="user-name">
                                    <?php echo htmlspecialchars($user['First Name'] ?? 'N/A'); ?> 
                                    <?php echo htmlspecialchars($user['Last Name'] ?? ''); ?>
                                </div>
                                <div class="user-email">
                                    <?php echo htmlspecialchars($user['Email'] ?? ''); ?>
                                </div>
                            </div>
                        </div>

                        <div class="user-info">
                            <div class="info-item">
                                <div class="info-label">Room</div>
                                <div class="info-value">
                                    <span class="room-badge"><?php echo htmlspecialchars($user['Room'] ?? 'N/A'); ?></span>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Password</div>
                                <div class="info-value">
                                    <?php echo htmlspecialchars($user['Password'] ?? 'N/A'); ?>
                                </div>
                            </div>

                            <?php if (!empty($user['Registered At'])): ?>
                                <div class="timestamp">
                                    Registered: <?php echo htmlspecialchars($user['Registered At']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-users">
                <h2>No Users Registered Yet</h2>
                <p>Be the first to register!</p>
            </div>
        <?php endif; ?>

        <div class="btn-group">
            <a href="index.php" class="btn">➕ Register New User</a>
            <a href="error.php" class="btn btn-secondary">⚠️ Test Errors</a>
        </div>
    </div>
</body>
</html>