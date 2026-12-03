<?php
// ================== ERROR REPORTING ==================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ================== MESSAGES ==================
$success_message = "";
$error_message = "";

// ================== FORM HANDLING ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ================== DB CONNECTION ==================
    $conn = new mysqli("localhost", "root", "", "studysync_db");
    if ($conn->connect_error) {
        die("Database connection failed");
    }

    // ================== FORM DATA ==================
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $age = (int)($_POST['age'] ?? 0);
    $region = $_POST['region'] ?? '';

    // ================== VALIDATION ==================
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {

        // ================== CHECK EMAIL ==================
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error_message = "Email already exists!";
            $check->close();
        } else {
            $check->close();

            // ================== HASH PASSWORD ==================
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // ================== INSERT USER ==================
            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password, age, region)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssis", $name, $email, $hashed_password, $age, $region);

            if ($stmt->execute()) {
                $success_message = "Account created successfully! You can now log in.";
            } else {
                $error_message = "Something went wrong. Try again.";
            }

            $stmt->close();
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up • StudySync</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
body {
  background: linear-gradient(135deg, #e6ebf2, #d0d9f0);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}
.sticker { position: absolute; font-size: 90px; color: rgba(0,0,0,0.08); pointer-events: none; }
.sticker1 { top:50px; left:60px; transform: rotate(-25deg); }
.sticker2 { bottom:80px; right:80px; transform: rotate(20deg); }
.sticker3 { top:150px; right:180px; transform: rotate(-35deg); }
.sticker4 { bottom:160px; left:200px; transform: rotate(45deg); }

.signup-box {
  background: #fff;
  width: 420px;
  padding: 30px;
  border-radius: 22px;
  box-shadow: 0 15px 45px rgba(0,0,0,0.12);
  text-align: center;
  z-index: 1;
}
.signup-box h1 { color: #1e3a8a; margin-bottom: 10px; }
.signup-box p { color: #555; margin-bottom: 15px; }

.signup-box input,
.signup-box select {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 16px;
  border-radius: 10px;
  border: 1px solid #ccc;
}

.signup-box button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  background: #1e3a8a;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
}
.signup-box button:hover { background: #162d6f; }

.message-success { color: green; margin-bottom: 12px; }
.message-error { color: red; margin-bottom: 12px; }

.back-login {
  margin-top: 15px;
  font-size: 0.9em;
}
.back-login a {
  color: #1e3a8a;
  text-decoration: none;
  font-weight: 600;
}
</style>
</head>

<body>

<i class="fa-solid fa-user-plus sticker sticker1"></i>
<i class="fa-solid fa-book sticker sticker2"></i>
<i class="fa-solid fa-laptop sticker sticker3"></i>
<i class="fa-solid fa-pencil sticker sticker4"></i>

<div class="signup-box">
  <h1>Create Account</h1>
  <p>Join StudySync and start studying smarter</p>

  <?php if ($error_message): ?>
    <div class="message-error"><?= htmlspecialchars($error_message) ?></div>
  <?php endif; ?>

  <?php if ($success_message): ?>
    <div class="message-success"><?= htmlspecialchars($success_message) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <input type="number" name="age" placeholder="Age" min="16" max="60" required>

    <select name="region" required>
      <option value="" disabled selected>Select Region</option>
      <option value="Prishtine">Prishtinë</option>
      <option value="Prizren">Prizren</option>
      <option value="Peje">Pejë</option>
      <option value="Mitrovice">Mitrovicë</option>
      <option value="Ferizaj">Ferizaj</option>
      <option value="Gjilan">Gjilan</option>
      <option value="Gjakove">Gjakovë</option>
    </select>

    <button type="submit">Sign Up</button>
  </form>

  <div class="back-login">
    Already have an account? <a href="login.php">Login</a>
  </div>
</div>

</body>
</html>
