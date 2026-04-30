<?php
require_once 'config/ErrorHandler.php';
require_once 'config/Database.php';
require_once 'models/User.php';

use App\Config\ErrorHandler;
use App\Models\User;

$errorHandler = ErrorHandler::getInstance();
$user = new User();

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $errorHandler->addError('user', 'No user ID provided.');
    header("Location: display.php?error=1");
    exit();
}

$user->id = $_GET['id'];

if ($user->delete()) {
    header("Location: display.php?deleted=1");
    exit();
} else {
    $errorHandler->addError('user', 'Unable to delete user. The user may not exist or has already been deleted.');
    header("Location: display.php?error=1");
    exit();
}