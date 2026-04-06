<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form - Day 3 Lab</title>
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
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }

        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 2px dashed #e1e1e1;
            border-radius: 8px;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }

        input[type="file"]:hover {
            border-color: #667eea;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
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

        .hint {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }

        .required {
            color: #e74c3c;
        }

        .view-link {
            text-align: center;
            margin-top: 20px;
        }

        .view-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .view-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Registration Form</h1>

        <form action="process.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="fname">First Name <span class="required">*</span></label>
                <input type="text" id="fname" name="fname" required placeholder="Enter your first name">
            </div>

            <div class="form-group">
                <label for="lname">Last Name <span class="required">*</span></label>
                <input type="text" id="lname" name="lname" required placeholder="Enter your last name">
            </div>

            <div class="form-group">
                <label for="email">Email Address <span class="required">*</span></label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">
                <p class="hint">Example: username@example.com</p>
            </div>

            <div class="form-group">
                <label for="password">Password <span class="required">*</span></label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
                <p class="hint">Must be 8 characters, lowercase letters, numbers, and underscores only</p>
            </div>

            <div class="form-group">
                <label for="room">Room Number <span class="required">*</span></label>
                <select id="room" name="room" required>
                    <option value="">-- Select a Room --</option>
                    <option value="Application1">Application 1</option>
                    <option value="Application2">Application 2</option>
                    <option value="cloud">Cloud</option>
                </select>
            </div>

            <div class="form-group">
                <label for="profile_picture">Profile Picture <span class="required">*</span></label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*" required>
                <p class="hint">Allowed formats: JPG, PNG, GIF, WebP</p>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>

        <div class="view-link">
            <a href="view.php">📄 View Registered Users</a>
        </div>
    </div>
</body>
</html>