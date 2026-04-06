<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$fname = isset($_POST['fname']) ? trim($_POST['fname']) : '';
$lname = isset($_POST['lname']) ? trim($_POST['lname']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$room = isset($_POST['room']) ? $_POST['room'] : '';

$errors = [];


function validateEmailWithFilter($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}


function validateEmailWithRegex($email) {
    $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    return preg_match($pattern, $email) === 1;
}

if (empty($email)) {
    $errors[] = "Email is required.";
} else {
    $isValidFilter = validateEmailWithFilter($email);
    $isValidRegex = validateEmailWithRegex($email);
    
    if (!$isValidFilter || !$isValidRegex) {
        $errors[] = "Invalid email address format. Please enter a valid email (e.g., user@example.com).";
    }
}


// ==========================================
// a. Only 8 chars
// b. Doesn't allow special chars - only underscore allowed
// c. Doesn't accept Capital characters (lowercase only)
function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) !== 8) {
        $errors[] = "Password must be exactly 8 characters long (currently " . strlen($password) . ").";
    }
    
    if (preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password cannot contain capital letters.";
    }
    

    if (!preg_match('/^[a-z0-9_]+$/', $password)) {
        $errors[] = "Password can only contain lowercase letters, numbers, and underscores.";
    }
    
    return $errors;
}

if (empty($password)) {
    $errors[] = "Password is required.";
} else {
    $passwordErrors = validatePassword($password);
    $errors = array_merge($errors, $passwordErrors);
}

if (empty($fname)) {
    $errors[] = "First name is required.";
}

if (empty($lname)) {
    $errors[] = "Last name is required.";
}

if (empty($room)) {
    $errors[] = "Room selection is required.";
}

$profilePictureName = '';
$uploadDir = __DIR__ . '/uploads/';

// Create uploads directory if it doesn't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Validate file upload
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
    $fileName = $_FILES['profile_picture']['name'];
    $fileSize = $_FILES['profile_picture']['size'];
    $fileType = $_FILES['profile_picture']['type'];
    
    
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $imageInfo = @getimagesize($fileTmpPath);
    if ($imageInfo === false) {
        $errors[] = "The uploaded file is not a valid image.";
    } else {
   
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($fileType, $allowedMimeTypes)) {
            $errors[] = "Invalid image format. Allowed formats: JPG, PNG, GIF, WebP.";
        }
        
    
        if ($fileSize > 5 * 1024 * 1024) {
            $errors[] = "File size must not exceed 5MB.";
        }
        
        $newFileName = uniqid('profile_', true) . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;
        
        if (empty($errors)) {
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $profilePictureName = $newFileName;
            } else {
                $errors[] = "Error uploading file. Please try again.";
            }
        }
    }
} else {
    $uploadError = $_FILES['profile_picture']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($uploadError !== UPLOAD_ERR_NO_FILE) {
        $errors[] = "Error uploading profile picture. Error code: " . $uploadError;
    } else {
        $errors[] = "Profile picture is required.";
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_input'] = [
        'fname' => $fname,
        'lname' => $lname,
        'email' => $email,
        'room' => $room
    ];
    header("Location: error.php");
    exit();
}


$userData = [
    'First Name' => $fname,
    'Last Name' => $lname,
    'Email' => $email,
    'Password' => $password, 
    'Room' => $room,
    'Profile Picture' => $profilePictureName,
    'Registered At' => date('Y-m-d H:i:s')
];


$dataString = "";
foreach ($userData as $key => $value) {
    $dataString .= "$key: $value\n";
}
$dataString .= "\n"; 

$userInfoFile = __DIR__ . '/userInfo.txt';

$existingContent = '';
if (file_exists($userInfoFile)) {
    $existingContent = file_get_contents($userInfoFile);
}

$newContent = $existingContent . $dataString;
if (file_put_contents($userInfoFile, $newContent) !== false) {

    header("Location: view.php");
    exit();
} else {
 
    $_SESSION['errors'] = ["Error saving data. Please try again."];
    header("Location: error.php");
    exit();
}
?>