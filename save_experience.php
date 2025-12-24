<?php
require_once 'config/config.php';
require_once 'includes/session.php';
require_once 'classes/Database.php';
require_once 'classes/DrivingExperience.php';
require_once 'classes/Maneuver.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$experienceDate = $_POST['experience_date'] ?? '';
$startTime = $_POST['start_time'] ?? '';
$endTime = $_POST['end_time'] ?? '';
$kilometers = $_POST['kilometers'] ?? '';
$weatherId = $_POST['weather_id'] ?? '';
$roadTypeId = $_POST['road_type_id'] ?? '';
$trafficLevelId = $_POST['traffic_level_id'] ?? '';
$notes = $_POST['notes'] ?? '';
$maneuverIds = $_POST['maneuvers'] ?? [];
$id = $_POST['id'] ?? null;

if (
    empty($experienceDate) || empty($startTime) || empty($endTime) ||
    empty($kilometers) || empty($weatherId) || empty($roadTypeId) || empty($trafficLevelId)
) {
    setErrorMessage('All required fields must be filled!');
    header('Location: add_experience.php');
    exit;
}

if ($kilometers <= 0) {
    setErrorMessage('Distance must be greater than 0!');
    header('Location: add_experience.php');
    exit;
}

if ($startTime >= $endTime) {
    setErrorMessage('End time must be after start time!');
    header('Location: add_experience.php');
    exit;
}

$drivingExp = new DrivingExperience();

if ($id) {
    $drivingExp->setId($id);
}

$drivingExp->setExperienceDate($experienceDate);
$drivingExp->setStartTime($startTime);
$drivingExp->setEndTime($endTime);
$drivingExp->setKilometers($kilometers);
$drivingExp->setWeatherId($weatherId);
$drivingExp->setRoadTypeId($roadTypeId);
$drivingExp->setTrafficLevelId($trafficLevelId);
$drivingExp->setNotes($notes);

if ($drivingExp->save()) {
    $db = Database::getInstance()->getConnection();
    $lastId = $id ? $id : $db->lastInsertId();

    $maneuverObj = new Maneuver();
    $maneuverObj->addToExperience($lastId, $maneuverIds);

    if ($id) {
        setSuccessMessage('Driving experience updated successfully!');
    } else {
        setSuccessMessage('Driving experience added successfully!');
    }
    header('Location: index.php');
} else {
    setErrorMessage('Failed to save driving experience. Please try again.');
    if ($id) {
        header('Location: edit_experience.php?id=' . $id);
    } else {
        header('Location: add_experience.php');
    }
}
exit;
