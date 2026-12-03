<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['error'=>'Not logged in']);
    exit;
}

include 'db.php';
$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// Fetch grades
if($action==='fetch'){
    $stmt = $conn->prepare("SELECT id, course, assignment, grade, status FROM grades WHERE user_id=:uid");
    $stmt->execute([':uid'=>$user_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Update grade
if($action==='update'){
    $id = intval($_POST['id']??0);
    $key = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';

    if(!in_array($key, ['assignment','grade','status'])){
        echo json_encode(['error'=>'Invalid key']); exit;
    }

    $stmt = $conn->prepare("UPDATE grades SET $key=:val WHERE id=:id AND user_id=:uid");
    $stmt->execute([':val'=>$value, ':id'=>$id, ':uid'=>$user_id]);
    echo json_encode(['success'=>true]);
    exit;
}

// Optional: Add default grades for a user
if($action==='init'){
    $courses = ["Computer Science 101","Mathematics II","Web Development",
                "Data Structures","Artificial Intelligence","Database Systems"];
    foreach($courses as $c){
        $stmt = $conn->prepare("INSERT INTO grades (user_id, course, assignment, grade, status)
                                VALUES (:uid,:course,'Lab',7,'notCompleted')");
        $stmt->execute([':uid'=>$user_id, ':course'=>$c]);
    }
    echo json_encode(['success'=>true]);
    exit;
}
?>
