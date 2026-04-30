<?php
require_once __DIR__ . '/vendor/autoload.php';

$page = $_GET['page'] ?? 'allUsers';

switch ($page) {
    case 'allUsers':
        include __DIR__ . '/Views/AllUsers.php';
        break;
    case 'oneUser':
        include __DIR__ . '/Views/OneUser.php';
        break;
    default:
        include __DIR__ . '/Views/AllUsers.php';
        break;
}