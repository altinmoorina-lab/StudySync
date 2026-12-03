<?php
session_start();
include 'db.php';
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
<title>My Courses - StudySync</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
body, html { margin:0; padding:0; font-family:'Inter', sans-serif; background:#0a0f1a; color:#ddd; transition: background 0.5s, color 0.5s; }
body.light-mode { background:#f5f5f5; color:#333; }
.container { display:flex; min-height:100vh; transition: background 0.5s; }
.sidebar { width:240px; padding:40px 20px 20px 20px; display:flex; flex-direction:column; gap:20px; background:#131a28; box-shadow:2px 0 12px rgba(0,0,0,0.6); transition: background 0.5s, color 0.5s; }
body.light-mode .sidebar { background:#ddd; color:#222; }
.sidebar h1 { color:#6ca0dc; font-size:1.8em; margin-bottom:30px; text-align:left; }
.sidebar a { color:#ccc; text-decoration:none; font-size:1.1em; display:flex; align-items:center; gap:10px; padding:12px; border-radius:8px; transition: background 0.3s, transform 0.3s, color 0.5s; }
body.light-mode .sidebar a { color:#333; }
.sidebar a:hover { background: #1a2236; transform: translateX(6px); color:#fff; }
body.light-mode .sidebar a:hover { background:#bbb; color:#000; }
.sidebar a.active { background:#1a2236; color:#fff; }
.sidebar a .icon { font-size:1.5em; }
.main { flex:1; padding:30px; display:grid; grid-template-columns: repeat(4, 1fr); gap:25px; align-content: start; }
.course-card { background:#1d2640; padding:25px; border-radius:16px; position:relative; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.2); transition: transform 0.4s, box-shadow 0.4s, background 0.5s, color 0.5s; display:flex; flex-direction:column; justify-content:space-between; min-height:220px; opacity:0; animation: fadeIn 0.6s forwards; }
body.light-mode .course-card { background:#fff; color:#222; }
.course-card:hover { transform: translateY(-8px) scale(1.03); box-shadow:0 25px 60px rgba(0,0,0,0.3); }
.course-card h3 { margin:0 0 10px; font-size:1.3em; color:#6ca0dc; }
body.light-mode .course-card h3 { color:#1e3a8a; }
.course-card p { font-size:0.95em; color:#bbb; line-height:1.5; }
body.light-mode .course-card p { color:#555; }
.progress-container { background: rgba(255,255,255,0.1); border-radius:10px; height:10px; overflow:hidden; margin-top:15px; }
body.light-mode .progress-container { background: rgba(0,0,0,0.1); }
.progress-bar { height:10px; border-radius:10px; background: #ff7a00; transition: width 1s ease-in-out; }
.sticker { position:absolute; font-size:40px; color:rgba(200,200,200,0.2); pointer-events:none; bottom:10px; left:10px; transition: transform 0.4s; }
.about { grid-column:1/-1; background:#1d2640; color:#ddd; padding:30px 25px; border-radius:16px; box-shadow:0 15px 40px rgba(0,0,0,0.2); line-height:1.6; margin-top:30px; }
body.light-mode .about { background:#fff; color:#222; }
#mode-icon { position:fixed; bottom:20px; left:20px; font-size:2em; cursor:pointer; z-index:100; transition:transform 0.3s; }
#mode-icon:hover { transform:scale(1.2); }
@keyframes fadeIn { from { opacity:0; transform: translateY(40px);} to { opacity:1; transform: translateY(0); } }
.course-card:nth-child(1){animation-delay:0.1s} .course-card:nth-child(2){animation-delay:0.3s} .course-card:nth-child(3){animation-delay:0.5s} .course-card:nth-child(4){animation-delay:0.7s} .course-card:nth-child(5){animation-delay:0.9s} .course-card:nth-child(6){animation-delay:1.1s} .course-card:nth-child(7){animation-delay:1.3s} .course-card:nth-child(8){animation-delay:1.5s}
@media(max-width:768px){ .sidebar{width:200px; padding:30px 15px;} .main{grid-template-columns:repeat(2,1fr);} }
</style>
</head>
<body>
<div class="container">
<nav class="sidebar">
  <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
  <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>
  <a href="courses.php" class="active"><span class="icon">📚</span> My Courses</a>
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
</script>
<script type="text/babel">
const { useEffect, useRef } = React;

const COURSES = [
  { title:"Computer Science 101", desc:"Introduction to computer science, programming basics, and algorithms.", progress:70, sticker:"💻" },
  { title:"Mathematics II", desc:"Advanced calculus, linear algebra, and problem-solving techniques.", progress:45, sticker:"📐" },
  { title:"Web Development", desc:"Learn HTML, CSS, JavaScript, and modern frontend frameworks.", progress:60, sticker:"🌐" },
  { title:"Data Structures", desc:"Explore arrays, linked lists, trees, graphs, and their applications.", progress:50, sticker:"🗂️" },
  { title:"Artificial Intelligence", desc:"Introduction to AI, machine learning basics, and neural networks.", progress:30, sticker:"🤖" },
  { title:"Database Systems", desc:"Learn about relational databases, SQL, and data modeling.", progress:55, sticker:"🗄️" },
  { title:"Operating Systems", desc:"Understand processes, memory management, and file systems.", progress:40, sticker:"🖥️" },
  { title:"Computer Networks", desc:"Study network protocols, TCP/IP, and communication models.", progress:65, sticker:"🌐" },
];

function CourseCard({ title, desc, progress, sticker }) {
  const barRef = useRef(null);
  const cardRef = useRef(null);

  useEffect(() => {
    setTimeout(() => { if(barRef.current) barRef.current.style.width = progress + '%'; }, 400);
    const card = cardRef.current;
    if(!card) return;
    const handleMouseMove = (e) => {
      const s = card.querySelector('.sticker');
      if(!s) return;
      const x = (e.offsetX - card.offsetWidth/2)/10;
      const y = (e.offsetY - card.offsetHeight/2)/10;
      s.style.transform = `translate(${x}px, ${y}px) rotate(-15deg)`;
    };
    card.addEventListener('mousemove', handleMouseMove);
    return () => card.removeEventListener('mousemove', handleMouseMove);
  }, []);

  return (
    <div className="course-card" ref={cardRef}>
      <div>
        <h3>{title}</h3>
        <p>{desc}</p>
        <div className="progress-container">
          <div className="progress-bar" ref={barRef} style={{width:'0%'}}></div>
        </div>
      </div>
      <div className="sticker">{sticker}</div>
    </div>
  );
}

function CoursesPage() {
  return (
    <main className="main">
      {COURSES.map((c, i) => <CourseCard key={i} {...c} />)}
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<CoursesPage />);
</script>
</body>
</html>
