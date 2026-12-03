<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: studysync.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings - StudySync</title>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
  body, html {
    margin: 0; padding: 0;
    font-family: Arial, sans-serif;
    background: #0a0f1a; color: #ddd;
    transition: background 0.5s, color 0.5s;
  }
  body.light-mode { background: #f5f5f5; color: #333; }
  .container { display: flex; min-height: 100vh; }

  .sidebar { background: #131a28; width: 240px; padding: 40px 20px; display: flex; flex-direction: column; gap: 20px; box-shadow: 2px 0 8px rgba(0,0,0,0.5); }
  body.light-mode .sidebar { background: #ddd; }
  .sidebar h1 { color: #6ca0dc; font-size: 1.8em; margin-bottom: 30px; }
  .sidebar a { color: #ccc; text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 5px; }
  body.light-mode .sidebar a { color: #333; }
  .sidebar a:hover { background: #1a2236; color: #fff; }
  .sidebar a.active { background:#1a2236; color:#fff; }
  .icon { font-size: 1.5em; }

  .main { flex: 1; padding: 30px; }
  h2 { color: #6ca0dc; }

  .setting-group { background: #1d2640; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
  body.light-mode .setting-group { background: #fff; color: #222; }

  label { display: block; margin-bottom: 10px; font-weight: bold; }

  input, select {
    width: 100%; padding: 10px; border-radius: 5px; margin-bottom: 15px;
    border: 1px solid #444; background: #0a0f1a; color: #ddd; box-sizing:border-box;
  }
  body.light-mode input, body.light-mode select { background: #f5f5f5; color: #222; border: 1px solid #ccc; }

  button { padding: 10px 20px; background: #6ca0dc; border: none; border-radius: 5px; color: #fff; cursor: pointer; }
  button:hover { background: #5b8ac4; }

  #mode-icon { position: fixed; bottom: 20px; left: 20px; font-size: 2em; cursor: pointer; }
</style>
</head>
<body>
<div class="container">
  <nav class="sidebar">
    <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
    <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>
    <a href="student.php"><span class="icon">📚</span> My Courses</a>
    <a href="assignments.php"><span class="icon">📝</span> Assignments</a>
    <a href="grades.php"><span class="icon">📊</span> Grades</a>
    <a href="calendar.php"><span class="icon">📅</span> Calendar</a>
    <a href="messages.php"><span class="icon">📨</span> Messages</a>
    <a href="settings.php" class="active"><span class="icon">⚙️</span> Settings</a>
  </nav>
  <div id="root" style="flex:1;"></div>
</div>
<div id="mode-icon" onclick="toggleMode()">🌙</div>
<script>
function toggleMode() {
  document.body.classList.toggle("light-mode");
  document.getElementById("mode-icon").textContent = document.body.classList.contains("light-mode") ? "☀️" : "🌙";
}
</script>
<script type="text/babel">
const { useState } = React;

const translations = {
  en: { settings:"Settings", language:"Language", theme:"Theme", dark:"Dark Mode", light:"Light Mode", name:"Name", email:"Email", password:"Password", save:"Save Changes", danger:"Danger Zone", logout:"Log Out" },
  al: { settings:"Cilësimet", language:"Gjuha", theme:"Tema", dark:"Modaliteti i Errët", light:"Modaliteti i Ndritshëm", name:"Emri", email:"Email", password:"Fjalëkalimi", save:"Ruaj Ndryshimet", danger:"Zona e Rrezikut", logout:"Dil" }
};

function SettingsPage() {
  const [lang, setLang] = useState(localStorage.getItem("language") || "en");
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const t = translations[lang] || translations.en;

  function handleLangChange(val) {
    setLang(val);
    localStorage.setItem("language", val);
  }

  function handleThemeChange(val) {
    document.body.classList.toggle("light-mode", val === "light");
    document.getElementById("mode-icon").textContent = val === "light" ? "☀️" : "🌙";
  }

  return (
    <main className="main">
      <h2>{t.settings}</h2>

      <div className="setting-group">
        <label>{t.language}</label>
        <select value={lang} onChange={e=>handleLangChange(e.target.value)}>
          <option value="en">English</option>
          <option value="al">Albanian</option>
        </select>
      </div>

      <div className="setting-group">
        <label>{t.theme}</label>
        <select onChange={e=>handleThemeChange(e.target.value)}>
          <option value="dark">{t.dark}</option>
          <option value="light">{t.light}</option>
        </select>
      </div>

      <div className="setting-group">
        <label>{t.name}</label>
        <input type="text" value={name} onChange={e=>setName(e.target.value)} />
        <label>{t.email}</label>
        <input type="email" value={email} onChange={e=>setEmail(e.target.value)} />
        <label>{t.password}</label>
        <input type="password" value={password} onChange={e=>setPassword(e.target.value)} />
        <button>{t.save}</button>
      </div>

      <div className="setting-group">
        <label>{t.danger}</label>
        <a href="studysync.php" style={{color:'red'}}>{t.logout}</a>
      </div>
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<SettingsPage />);
</script>
</body>
</html>
