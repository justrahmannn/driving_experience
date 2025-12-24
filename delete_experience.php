<?php
require_once 'config/config.php';
require_once 'includes/session.php';
require_once 'classes/Database.php';
require_once 'classes/DrivingExperience.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    setErrorMessage('Invalid experience ID!');
    header('Location: index.php');
    exit;
}

$drivingExp = new DrivingExperience();

if ($drivingExp->delete($id)) {
    setSuccessMessage('Driving experience deleted successfully!');
} else {
    setErrorMessage('Failed to delete driving experience. Please try again.');
}

header('Location: index.php');
exit;
