<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$day = $_POST['day'] ?? '';
$note = $_POST['note'] ?? '';

// Get existing events
$stmt = $conn->prepare("SELECT events_json FROM calendar WHERE user_id=?");
$stmt->execute([$user_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
$events = $data ? json_decode($data['events_json'], true) : [];

// Update event
$events[$day] = $note;
$events_json = json_encode($events);

// Insert or update
if($data){
    $stmt = $conn->prepare("UPDATE calendar SET events_json=? WHERE user_id=?");
    $stmt->execute([$events_json, $user_id]);
} else {
    $stmt = $conn->prepare("INSERT INTO calendar(user_id, events_json) VALUES(?,?)");
    $stmt->execute([$user_id, $events_json]);
}
?>
