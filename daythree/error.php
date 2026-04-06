<?php
session_start();

// Get errors from session
$errors = $_SESSION['errors'] ?? [];

// Clear the session errors after retrieving them
unset($_SESSION['errors']);
unset($_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation Error</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            text-align: center;
            color: #e74c3c;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .error-icon {
            text-align: center;
            font-size: 64px;
            margin-bottom: 20px;
        }

        .error-list {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .error-list h3 {
            color: #c53030;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .error-list ul {
            list-style: none;
            padding: 0;
        }

        .error-list li {
            color: #742a2a;
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
            border-bottom: 1px solid #fed7d7;
        }

        .error-list li:last-child {
            border-bottom: none;
        }

        .error-list li::before {
            content: "⚠️";
            position: absolute;
            left: 0;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">❌</div>
        <h1>Validation Error</h1>
        <p class="subtitle">Please fix the following issues and try again:</p>

        <?php if (!empty($errors)): ?>
            <div class="error-list">
                <h3>Errors Found (<?php echo count($errors); ?>)</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="error-list">
                <p style="text-align: center; color: #742a2a;">An unknown error occurred. Please try again.</p>
            </div>
        <?php endif; ?>

        <div class="btn-group">
            <a href="index.php" class="btn btn-primary">← Back to Form</a>
        </div>

        <div class="back-link">
            <a href="view.php">📄 View Registered Users</a>
        </div>
    </div>
</body>
</html>