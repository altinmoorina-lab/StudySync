<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])){ echo json_encode(['error'=>'Not logged in']); exit; }
include 'db.php';
$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// Fetch assignments
if($action==='fetch'){
    $stmt=$conn->prepare("SELECT id, course, type, due_days FROM assignments WHERE user_id=:uid ORDER BY id DESC");
    $stmt->execute([':uid'=>$user_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Add assignment
if($action==='add'){
    $course=$_POST['course']??''; $type=$_POST['type']??''; $days=intval($_POST['days']??0);
    if(!$course || !$type || !$days){ echo json_encode(['error'=>'Invalid input']); exit; }
    $stmt=$conn->prepare("INSERT INTO assignments (user_id, course, type, due_days) VALUES (:uid,:course,:type,:days)");
    $stmt->execute([':uid'=>$user_id, ':course'=>$course, ':type'=>$type, ':days'=>$days]);
    echo json_encode(['success'=>true]);
    exit;
}

// Delete assignment
if($action==='delete'){
    $id=intval($_POST['id']??0);
    $stmt=$conn->prepare("DELETE FROM assignments WHERE id=:id AND user_id=:uid");
    $stmt->execute([':id'=>$id, ':uid'=>$user_id]);
    echo json_encode(['success'=>true]);
    exit;
}

// Get completed
if($action==='get_completed'){
    $stmt=$conn->prepare("SELECT completed_assignments FROM users WHERE id=:uid");
    $stmt->execute([':uid'=>$user_id]);
    $completed=$stmt->fetchColumn();
    echo json_encode(['completed'=>intval($completed)]);
    exit;
}

// Update completed
if($action==='update_completed'){
    $completed=intval($_POST['completed']??0);
    $stmt=$conn->prepare("UPDATE users SET completed_assignments=:c WHERE id=:uid");
    $stmt->execute([':c'=>$completed, ':uid'=>$user_id]);
    echo json_encode(['success'=>true]);
    exit;
}
?>
