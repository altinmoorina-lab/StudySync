<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header("Location: dashboard.php");
    exit;
  }
  else {
    $error = "Invalid email or password!";
  }
}
$errorJson = json_encode($error);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
body { background: linear-gradient(135deg, #e6ebf2, #d0d9f0); min-height: 100vh; overflow: hidden; position: relative; }
.sticker { position: absolute; font-size: 80px; color: rgba(0,0,0,0.08); pointer-events: none; }
.sticker1 { top:50px; left:50px; transform: rotate(-25deg); }
.sticker2 { bottom:80px; right:60px; transform: rotate(20deg); font-size:100px; }
.sticker3 { top:200px; right:150px; transform: rotate(-40deg); }
.sticker4 { bottom:150px; left:220px; transform: rotate(50deg); }
.sticker5 { top:300px; left:100px; transform: rotate(-30deg); font-size:90px; }
.sticker6 { top:120px; left:400px; transform: rotate(45deg); }
.container { max-width: 1100px; margin: 0 auto; padding: 20px; position: relative; z-index: 1; }
header { text-align: center; margin-bottom: 40px; }
header h1 { font-size: 2.5em; color: #1e3a8a; }
header p { font-size: 1.1em; margin-top: 15px; }
.login-form { max-width: 420px; margin: 0 auto 50px; background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); text-align: center; }
.login-form h2 { margin-bottom: 20px; color: #1e3a8a; }
.login-form input { width: 100%; padding: 12px 15px; margin-bottom: 20px; border-radius: 10px; border: 1px solid #ccc; font-size:1em; }
.login-form button, .login-form a { width: 100%; padding: 12px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-bottom: 10px; display: inline-block; text-align: center; text-decoration: none; font-size:1em; }
.login-btn { background: #1e3a8a; color: #fff; }
.login-btn:hover { background: #162d6f; }
.signup-btn { background: transparent; color: #1e3a8a; border: 2px solid #1e3a8a !important; }
.signup-btn:hover { background: #1e3a8a; color: #fff; }
.error-msg { color: red; margin-top: 10px; font-size: 0.9em; }
.dashboard { display: flex; gap: 25px; justify-content: center; flex-wrap: wrap; }
.card { background: #fff; border-radius: 20px; width: 300px; padding: 25px; text-align: center; box-shadow: 0 15px 40px rgba(0,0,0,0.08); transition: 0.4s; }
.card:hover { transform: translateY(-10px); }
.card h3 { color: #1e3a8a; margin-bottom: 15px; }
.card p { color: #555; line-height: 1.5; }
footer { text-align: center; margin-top: 50px; color: #888; }
</style>
</head>
<body>

<!-- Background Stickers -->
<i class="fa-solid fa-book sticker sticker1"></i>
<i class="fa-solid fa-laptop sticker sticker2"></i>
<i class="fa-solid fa-wifi sticker sticker3"></i>
<i class="fa-solid fa-pencil sticker sticker4"></i>
<i class="fa-solid fa-file-lines sticker sticker5"></i>
<i class="fa-solid fa-code sticker sticker6"></i>

<div id="root"></div>

<script>
window.phpError = <?php echo $errorJson; ?>;
</script>

<script type="text/babel">
const { useState } = React;

const FEATURE_CARDS = [
  { title:"Smart Planner", desc:"Plan your study sessions, track deadlines, and stay organized effortlessly." },
  { title:"Content Hub", desc:"Upload, access, and share your study materials anytime, anywhere." },
  { title:"Student Matching", desc:"Connect with students who share your interests and study together." },
];

function LoginPage() {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const serverError = window.phpError || '';

  return (
    <div className="container">
      <header>
        <h1>StudySync</h1>
        <p>Your intelligent study assistant</p>
      </header>

      {/* The form POSTs to PHP for auth — React handles the UI only */}
      <div className="login-form">
        <h2>Log in</h2>
        <form method="POST">
          <input
            type="email"
            name="email"
            placeholder="Email"
            value={email}
            onChange={e=>setEmail(e.target.value)}
            required
          />
          <input
            type="password"
            name="password"
            placeholder="Password"
            value={password}
            onChange={e=>setPassword(e.target.value)}
            required
          />
          <button type="submit" className="login-btn">Log in</button>
        </form>
        <button className="signup-btn" onClick={()=>window.location.href='signup.php'}>Create an account</button>
        {serverError && <p className="error-msg">{serverError}</p>}
      </div>

      <div className="dashboard">
        {FEATURE_CARDS.map((c,i) => (
          <div key={i} className="card">
            <h3>{c.title}</h3>
            <p>{c.desc}</p>
          </div>
        ))}
      </div>

      <footer>&copy; 2025 StudySync. All rights reserved.</footer>
    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<LoginPage />);
</script>
</body>
</html>
