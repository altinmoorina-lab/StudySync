<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: studysync.php");
    exit;
}
include 'db.php';
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Grades - StudySync</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
body, html { margin: 0; padding: 0; font-family: 'Inter', sans-serif; background: #0a0f1a; color: #ddd; transition: background 0.5s, color 0.5s; }
body.light-mode { background: #f5f5f5; color: #333; }
.container { display: flex; min-height: 100vh; }

.sidebar { background: #131a28; width: 240px; padding: 40px 20px; display: flex; flex-direction: column; gap: 20px; box-shadow: 2px 0 8px rgba(0,0,0,0.5); }
body.light-mode .sidebar { background: #ddd; }
.sidebar h1 { color: #6ca0dc; font-size: 1.8em; margin-bottom: 30px; }
.sidebar a { color: #ccc; text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 5px; }
body.light-mode .sidebar a { color: #333; }
.sidebar a:hover { background: #1a2236; color: #fff; }
.sidebar a.active { background:#1a2236; color:#fff; }

.main { flex: 1; padding: 30px; }
h2 { color: #6ca0dc; }

table { width: 100%; border-collapse: collapse; background: #1d2640; border-radius: 10px; overflow: hidden; }
body.light-mode table { background: #fff; color: #222; }
th, td { padding: 15px; }
th { background: #162d6f; color: #fff; }

select { padding: 6px; border-radius: 5px; background: #131a28; color: #fff; cursor: pointer; border: none; }
body.light-mode select { background: #eee; color: #333; }

#mode-icon { position: fixed; bottom: 20px; left: 20px; font-size: 2em; cursor: pointer; }
</style>
</head>
<body>
<div class="container">
<nav class="sidebar">
  <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
  <a href="dashboard.php"><span>🏠</span> Dashboard</a>
  <a href="student.php"><span>📚</span> My Courses</a>
  <a href="assignments.php"><span>📝</span> Assignments</a>
  <a href="grades.php" class="active"><span>📊</span> Grades</a>
  <a href="calendar.php"><span>📅</span> Calendar</a>
  <a href="messages.php"><span>📨</span> Messages</a>
  <a href="settings.php"><span>⚙️</span> Settings</a>
</nav>
<div id="root" style="flex:1;"></div>
</div>
<div id="mode-icon" onclick="toggleMode()">🌙</div>
<script>
function toggleMode(){
  document.body.classList.toggle("light-mode");
  document.getElementById("mode-icon").textContent = document.body.classList.contains("light-mode") ? "☀️" : "🌙";
}
</script>
<script type="text/babel">
const { useState, useEffect } = React;

function GradesPage() {
  const [grades, setGrades] = useState([]);
  const currentLang = localStorage.getItem("language") || "en";
  const labels = {
    en: { completed:"Completed", notCompleted:"Not Completed" },
    al: { completed:"Përfunduar", notCompleted:"Jo e Përfunduar" }
  };
  const t = labels[currentLang] || labels.en;

  useEffect(() => { loadGrades(); }, []);

  async function loadGrades() {
    try {
      let res = await fetch('grades_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'action=fetch' });
      let data = await res.json();
      if(data.length === 0) {
        await fetch('grades_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'action=init' });
        res = await fetch('grades_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'action=fetch' });
        data = await res.json();
      }
      setGrades(data);
    } catch(e) { console.error(e); }
  }

  async function updateGrade(id, key, value) {
    await fetch('grades_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=update&id=${id}&key=${key}&value=${encodeURIComponent(value)}` });
  }

  function handleChange(id, key, value) {
    setGrades(prev => prev.map(g => g.id === id ? {...g, [key]: value} : g));
    updateGrade(id, key, value);
  }

  return (
    <main className="main">
      <h2>Grades Overview</h2>
      <table>
        <thead>
          <tr>
            <th>Course</th>
            <th>Assignment</th>
            <th>Grade</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          {grades.map(g => (
            <tr key={g.id}>
              <td>{g.course}</td>
              <td>
                <select value={g.assignment} onChange={e=>handleChange(g.id,'assignment',e.target.value)}>
                  {['Lab','Exam','Project'].map(o=><option key={o} value={o}>{o}</option>)}
                </select>
              </td>
              <td>
                <select value={g.grade} onChange={e=>handleChange(g.id,'grade',e.target.value)}>
                  {[5,6,7,8,9,10].map(n=><option key={n} value={n}>{n}</option>)}
                </select>
              </td>
              <td>
                <select value={g.status} onChange={e=>handleChange(g.id,'status',e.target.value)}>
                  <option value="completed">{t.completed}</option>
                  <option value="notCompleted">{t.notCompleted}</option>
                </select>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<GradesPage />);
</script>
</body>
</html>
