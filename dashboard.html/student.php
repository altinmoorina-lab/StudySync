<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: studysync.php");
    exit;
}
$userName = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome Student - StudySync</title>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
body, html { margin: 0; padding: 0; font-family: Arial, sans-serif; background: #0a0f1a; color: #ddd; transition: background 0.5s, color 0.5s; }
body.light-mode { background: #f5f5f5; color: #333; }
.container { display: flex; min-height: 100vh; transition: background 0.5s; }

/* Sidebar */
.sidebar { background: #131a28; width: 240px; padding: 40px 20px 20px 20px; display: flex; flex-direction: column; gap: 20px; box-shadow: 2px 0 8px rgba(0,0,0,0.5); transition: background 0.5s, color 0.5s; }
body.light-mode .sidebar { background: #ddd; color: #222; }
.sidebar h1 { color: #6ca0dc; font-size: 1.8em; margin-bottom: 30px; }
.sidebar a { color: #ccc; text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 5px; transition: background 0.3s, transform 0.3s, color 0.5s; }
body.light-mode .sidebar a { color: #333; }
.sidebar a:hover { background: #1a2236; transform: translateX(5px); color: #fff; }
body.light-mode .sidebar a:hover { background: #bbb; color: #000; }
.sidebar a .icon { font-size: 1.5em; }

/* Main content */
.main { flex: 1; padding: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }

/* Cards */
.card { background: #1d2640; padding: 20px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); transition: transform 0.3s, box-shadow 0.3s, background 0.5s; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; min-height: 150px; }
body.light-mode .card { background: #fff; color: #222; }
.card:hover { transform: translateY(-5px); box-shadow: 0 12px 20px rgba(0,0,0,0.5); }
.card .icon { font-size: 3em; margin-bottom: 10px; color: #6ca0dc; }
.card h3 { margin: 0 0 10px; font-size: 1.2em; }
.card p { font-size: 1em; color: #bbb; }
body.light-mode .card p { color: #555; }

/* Progress bars */
.progress-container { width: 100%; background: #0a0f1a; border-radius: 12px; overflow: hidden; margin-top: 10px; }
body.light-mode .progress-container { background: #eee; }
.progress-bar { height: 12px; background: #6ca0dc; border-radius: 12px; transition: width 1s ease-in-out; }

/* Floating dark/light mode icon */
#mode-icon { position: fixed; bottom: 20px; left: 20px; font-size: 2em; cursor: pointer; transition: transform 0.3s; z-index: 100; }
#mode-icon:hover { transform: scale(1.2); }

/* Welcome section */
.welcome-header { grid-column: 1 / -1; background:#162d6f; padding:30px; border-radius:12px; text-align:center; }
body.light-mode .welcome-header { background:#6ca0dc; color:#fff; }
.welcome-header h2 { font-size:2em; margin-bottom:10px; }
.welcome-header p { font-size:1.1em; color:#ddd; }
body.light-mode .welcome-header p { color:#fff; }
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
  <a href="settings.php"><span class="icon">⚙️</span> Settings</a>
</nav>

<div id="root" style="flex:1;"></div>
</div>

<div id="mode-icon" onclick="toggleMode()">🌙</div>

<script>
function toggleMode() {
  document.body.classList.toggle('light-mode');
  document.getElementById('mode-icon').textContent = document.body.classList.contains('light-mode') ? '☀️' : '🌙';
}
window.userName = "<?php echo $userName; ?>";
</script>

<script type="text/babel">
const { useEffect, useRef } = React;

function ProgressCard({ icon, title, desc, percent }) {
  const barRef = useRef(null);
  useEffect(() => {
    setTimeout(() => { if(barRef.current) barRef.current.style.width = percent + '%'; }, 300);
  }, []);
  return (
    <div className="card">
      <div className="icon">{icon}</div>
      <h3>{title}</h3>
      <p>{desc}</p>
      <div className="progress-container">
        <div className="progress-bar" ref={barRef} style={{width:'0%'}}></div>
      </div>
    </div>
  );
}

function StudentPage() {
  return (
    <main className="main">
      <div className="welcome-header" style={{gridColumn:'1 / -1'}}>
        <h2>Welcome, {window.userName}!</h2>
        <p>Track your personal progress and see insights about your courses, assignments, and overall performance. Keep motivated and stay on top of your study goals!</p>
      </div>
      <ProgressCard icon="📚" title="Course Completion" desc="75% of your enrolled courses completed" percent={75} />
      <ProgressCard icon="📝" title="Assignments Done" desc="12 out of 20 assignments completed" percent={60} />
      <ProgressCard icon="📊" title="Overall Grades" desc="Current GPA: 3.5 / 4.0" percent={87.5} />
      <div className="card" style={{gridColumn:'1 / -1'}}>
        <div className="icon">💡</div>
        <h3>Next Deadline</h3>
        <p>Don't forget: Your next assignment is due in 3 days. Keep up the good work!</p>
      </div>
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<StudentPage />);
</script>
</body>
</html>
