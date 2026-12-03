<?php
// api_fabrika.php
header('Content-Type: application/json');

$host = "localhost";
$dbname = "studysync_db"; // Nderrojeni nese eshte e nevojshme
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    echo json_encode(['error' => "Lidhja deshtoi: " . $e->getMessage()]);
    exit;
}

// Krijo tabelen nese nuk ekziston
$conn->exec("CREATE TABLE IF NOT EXISTS fabrika (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri_fabrikes VARCHAR(100) NOT NULL,
    lokacioni VARCHAR(100) NOT NULL
)");

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method == 'GET') {
    $stmt = $conn->prepare("SELECT * FROM fabrika ORDER BY id DESC");
    $stmt->execute();
    $fabrikat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($fabrikat);
}

elseif ($method == 'POST') {
    // CREATE
    $emri = $input['emri_fabrikes'] ?? '';
    $lokacioni = $input['lokacioni'] ?? '';
    if (!empty($emri) && !empty($lokacioni)) {
        $stmt = $conn->prepare("INSERT INTO fabrika (emri_fabrikes, lokacioni) VALUES (:emri, :lokacioni)");
        $stmt->execute([':emri' => $emri, ':lokacioni' => $lokacioni]);
        echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
    }
    else {
        echo json_encode(['error' => 'Fushat jane te zbrazeta']);
    }
}

elseif ($method == 'PUT') {
    // UPDATE
    $id = $input['id'] ?? '';
    $emri = $input['emri_fabrikes'] ?? '';
    $lokacioni = $input['lokacioni'] ?? '';
    if (!empty($id) && !empty($emri) && !empty($lokacioni)) {
        $stmt = $conn->prepare("UPDATE fabrika SET emri_fabrikes = :emri, lokacioni = :lokacioni WHERE id = :id");
        $stmt->execute([':emri' => $emri, ':lokacioni' => $lokacioni, ':id' => $id]);
        echo json_encode(['success' => true]);
    }
    else {
        echo json_encode(['error' => 'Fushat jane te zbrazeta']);
    }
}

elseif ($method == 'DELETE') {
    // DELETE
    $id = $_GET['id'] ?? '';
    if (!empty($id)) {
        $stmt = $conn->prepare("DELETE FROM fabrika WHERE id = :id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['success' => true]);
    }
    else {
        echo json_encode(['error' => 'Mungon ID']);
    }
}
?>
