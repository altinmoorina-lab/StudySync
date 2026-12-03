<?php
header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET, POST, DELETE, PUT');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Lidhja me Databazen (Database Connection)
$host = "localhost";
$dbname = "studysync_db"; // Nderrojeni nese eshte e nevojshme
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die(json_encode(["error" => "Database Connection Failed"]));
}

// Get the raw POST data from React
$input = json_decode(file_get_contents('php://input'), true);

$action = $_GET['action'] ?? ($input['action'] ?? '');

// CREATE TABLE
if ($action === 'init') {
    $conn->exec("CREATE TABLE IF NOT EXISTS fabrika (
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri_fabrikes VARCHAR(100) NOT NULL,
        lokacioni VARCHAR(100) NOT NULL
    )");
    echo json_encode(["success" => true, "message" => "Table Ready"]);
    exit;
}

// READ
if ($action === 'fetch') {
    $stmt = $conn->prepare("SELECT * FROM fabrika ORDER BY id DESC");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// CREATE / UPDATE
if ($action === 'save') {
    $id = $input['id'] ?? null;
    $emri = $input['emri_fabrikes'] ?? '';
    $lokacioni = $input['lokacioni'] ?? '';

    if (empty($emri) || empty($lokacioni)) {
        echo json_encode(["error" => "Plotesoni te gjitha fushat"]);
        exit;
    }

    if ($id) {
        $stmt = $conn->prepare("UPDATE fabrika SET emri_fabrikes = :emri, lokacioni = :lokacioni WHERE id = :id");
        $stmt->execute([':emri' => $emri, ':lokacioni' => $lokacioni, ':id' => $id]);
    }
    else {
        $stmt = $conn->prepare("INSERT INTO fabrika (emri_fabrikes, lokacioni) VALUES (:emri, :lokacioni)");
        $stmt->execute([':emri' => $emri, ':lokacioni' => $lokacioni]);
    }
    echo json_encode(["success" => true]);
    exit;
}

// DELETE
if ($action === 'delete') {
    $id = $input['id'] ?? null;
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM fabrika WHERE id = :id");
        $stmt->execute([':id' => $id]);
        echo json_encode(["success" => true]);
    }
    else {
        echo json_encode(["error" => "ID mungon"]);
    }
    exit;
}

// Default response
echo json_encode(["error" => "Invalid Action"]);
?>
