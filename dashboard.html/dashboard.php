<?php
session_start();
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
<title>Futuristic Student Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
body, html {
  margin:0; padding:0; font-family:'Inter', sans-serif; background:#0a0f1a; color:#ddd; transition: background 0.5s, color 0.5s;
}
body.light-mode { background:#f5f5f5; color:#333; }

.container { display:flex; min-height:100vh; transition: background 0.5s; }

/* Sidebar */
.sidebar {
  width:240px; padding:40px 20px 20px 20px;
  display:flex; flex-direction:column; gap:20px;
  background:#131a28; box-shadow:2px 0 12px rgba(0,0,0,0.6);
  transition: background 0.5s, color 0.5s;
}
body.light-mode .sidebar { background:#ddd; color:#222; }
.sidebar h1 { color:#6ca0dc; font-size:1.8em; margin-bottom:30px; text-align:left; }
.sidebar a {
  color:#ccc; text-decoration:none; font-size:1.1em;
  display:flex; align-items:center; gap:10px;
  padding:12px; border-radius:8px;
  transition: background 0.3s, transform 0.3s, color 0.5s;
}
body.light-mode .sidebar a { color:#333; }
.sidebar a:hover { background: #1a2236; transform: translateX(6px); color:#fff; }
body.light-mode .sidebar a:hover { background:#bbb; color:#000; }
.sidebar a .icon { font-size:1.5em; }

/* Main content */
.main {
  flex:1; padding:30px;
  display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap:25px;
}

/* Cards */
.card {
  background:#1d2640; padding:25px; border-radius:16px;
  position:relative; overflow:hidden;
  box-shadow:0 10px 30px rgba(0,0,0,0.2);
  transition: transform 0.4s, box-shadow 0.4s, background 0.5s, color 0.5s;
  display:flex; flex-direction:column; justify-content:center; text-align:center;
  min-height:200px; opacity:0; transform: translateY(40px);
  animation: fadeIn 0.6s forwards;
  cursor: pointer; text-decoration: none; color: inherit;
}
body.light-mode .card { background:#fff; color:#222; }
.card:hover { transform: translateY(-10px) scale(1.04); box-shadow:0 25px 60px rgba(0,0,0,0.3); }
.card .icon { font-size:2.8em; margin-bottom:15px; color:#6ca0dc; transition: transform 0.5s, color 0.5s; }
body.light-mode .card .icon { color:#1e3a8a; }
.card:hover .icon { transform: rotate(15deg) scale(1.15); color:#ff7a00; }
.card h3 { margin:0 0 12px; font-size:1.3em; }
.card p { font-size:0.95em; color:#bbb; line-height:1.5; }
body.light-mode .card p { color:#555; }

/* Stickers */
.sticker {
  position:absolute; font-size:50px; color:rgba(200,200,200,0.25);
  pointer-events:none;
  transition: transform 0.4s;
}

/* Animations */
.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.3s; }
.card:nth-child(3) { animation-delay: 0.5s; }
.card:nth-child(4) { animation-delay: 0.7s; }
.card:nth-child(5) { animation-delay: 0.9s; }
.card:nth-child(6) { animation-delay: 1.1s; }

@keyframes fadeIn { to { opacity:1; transform:translateY(0); } }

/* Dark/light mode icon */
#mode-icon { position:fixed; bottom:20px; left:20px; font-size:2em; cursor:pointer; z-index:100; transition:transform 0.3s; }
#mode-icon:hover { transform:scale(1.2); }

/* About section */
.about {
  grid-column:1/-1; background:#1d2640; color:#ddd;
  padding:30px 25px; border-radius:16px;
  box-shadow:0 15px 40px rgba(0,0,0,0.2);
  line-height:1.6; margin-top:30px;
}
body.light-mode .about { background:#fff; color:#222; }

/* Responsive */
@media (max-width:768px){ .sidebar{width:200px; padding:30px 15px;} }
</style>
</head>
<body>

<div class="container">
  <nav class="sidebar">
    <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
    <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>
    <a href="courses.php"><span class="icon">📚</span> My Courses</a>
    <a href="assignments.php"><span class="icon">📝</span> Assignments</a>
    <a href="grades.php"><span class="icon">📊</span> Grades</a>
    <a href="calendar.php"><span class="icon">📅</span> Calendar</a>
    <a href="messages.php"><span class="icon">📨</span> Messages</a>
    <a href="settings.php"><span class="icon">⚙️</span> Settings</a>
    <a href="logout.php" style="color:#ff4d4d;"><span class="icon">🚪</span> Log Out</a>
  </nav>

  <div id="root" style="flex:1;"></div>
</div>

<div id="mode-icon" onclick="toggleMode()">🌙</div>

<script>
function toggleMode() {
  document.body.classList.toggle('light-mode');
  const icon = document.getElementById('mode-icon');
  icon.textContent = document.body.classList.contains('light-mode') ? '☀️' : '🌙';
}
window.userName = "<?php echo $userName; ?>";
</script>

<script type="text/babel">
function Dashboard() {
  const cards = [
    { href:"student.php", icon:"👤", title:`Welcome, ${window.userName}!`, desc:"Track your courses and progress here.", sticker:"🧠" },
    { href:"courses.php", icon:"📚", title:"My Courses", desc:"View enrolled courses and materials.", sticker:".com" },
    { href:"assignments.php", icon:"📝", title:"Assignments", desc:"Check upcoming and past assignments.", sticker:"⏰" },
    { href:"grades.php", icon:"📊", title:"Grades", desc:"See your grades and progress.", sticker:"A+" },
    { href:"calendar.php", icon:"📅", title:"Calendar", desc:"Schedule, exams, and deadlines.", sticker:"14" },
    { href:"messages.php", icon:"📨", title:"Messages", desc:"New announcements and chat.", sticker:"💬" },
  ];

  return (
    <main className="main">
      {cards.map((card, i) => (
        <a key={i} href={card.href} className="card" style={{textDecoration:'none', color:'inherit'}}>
          <div className="icon">{card.icon}</div>
          <h3>{card.title}</h3>
          <p>{card.desc}</p>
          <div className="sticker">{card.sticker}</div>
        </a>
      ))}
      <div className="about">
        <h3>About StudySync</h3>
        <p>StudySync is your futuristic study assistant that brings together all your academic tools in a single platform. Plan your sessions, track assignments, monitor grades, and connect with peers seamlessly. Its modern interface, dynamic dashboards, and intelligent features are designed to simplify learning, boost productivity, and provide a clear overview of your educational journey. Whether you're organizing daily tasks or collaborating in groups, StudySync ensures your study experience is streamlined, efficient, and engaging.</p>
      </div>
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<Dashboard />);
</script>
</body>
</html>
