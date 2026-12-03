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
<title>Assignments - StudySync</title>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
body, html { margin:0; padding:0; font-family:'Inter',sans-serif; background:#0a0f1a; color:#ddd; transition: background 0.5s, color 0.5s; }
body.light-mode { background:#f5f5f5; color:#333; }
.container { display:flex; min-height:100vh; }
.sidebar { background:#131a28; width:240px; padding:40px 20px 20px 20px; display:flex; flex-direction:column; gap:20px; }
body.light-mode .sidebar { background:#ddd; color:#222; }
.sidebar h1 { color:#6ca0dc; font-size:1.8em; margin-bottom:30px; }
.sidebar a { color:#ccc; text-decoration:none; display:flex; align-items:center; gap:10px; padding:10px; border-radius:5px; transition:0.3s; }
.sidebar a:hover { background:#1a2236; color:#fff; transform: translateX(5px); }
body.light-mode .sidebar a:hover { background:#bbb; color:#000; }
.sidebar a .icon { font-size:1.5em; }
.sidebar a.active { background:#1a2236; color:#fff; }
.main { flex:1; padding:30px; display:grid; grid-template-columns:1fr; gap:20px; }
.card { background:#1d2640; padding:25px; border-radius:15px; min-height:220px; box-shadow:0 8px 20px rgba(0,0,0,0.5); transition:0.3s; }
body.light-mode .card { background:#fff; color:#222; }
.card:hover { transform: translateY(-5px); }
.card h3 { font-size:1.6em; margin-bottom:15px; color:#6ca0dc; }
body.light-mode .card h3 { color:#1e3a8a; }
.card p { font-size:1.1em; margin-bottom:10px; color:#bbb; }
body.light-mode .card p { color:#555; }
.form-labels { display:flex; gap:10px; margin-bottom:5px; font-weight:bold; font-size:0.95em; color:#aaa; }
body.light-mode .form-labels { color:#555; }
select { padding:8px 12px; border-radius:8px; font-size:1em; border:none; background:#131a28; color:#fff; cursor:pointer; }
body.light-mode select { background:#eee; color:#333; }
button { padding:6px 14px; border:none; border-radius:8px; cursor:pointer; background:#6ca0dc; color:#fff; font-weight:bold; transition:0.3s; }
button:hover { background:#5b8ac4; }
.delete-btn { background:#ff4d4d; color:#fff; padding:2px 6px; border-radius:5px; font-size:0.9em; margin-left:5px; border:none; cursor:pointer; }
.delete-btn:hover { background:#e04343; }
.assignment-list { margin-top:10px; list-style:none; padding:0; }
.assignment-list li { background:rgba(255,255,255,0.05); padding:10px 12px; margin-bottom:8px; border-radius:8px; display:flex; justify-content:space-between; align-items:center; }
body.light-mode .assignment-list li { background:#eee; color:#222; }
.progress-container { width:100%; background:#0a0f1a; border-radius:12px; overflow:hidden; margin-top:10px; height:22px; }
body.light-mode .progress-container { background:#eee; }
.progress-bar { height:100%; background:#6ca0dc; border-radius:12px; transition:width 0.5s ease-in-out; }
#mode-icon { position:fixed; bottom:20px; left:20px; font-size:1.5em; cursor:pointer; user-select:none; }
</style>
</head>
<body>
<div class="container">
    <nav class="sidebar">
        <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
        <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>
        <a href="student.php"><span class="icon">📚</span> My Courses</a>
        <a href="assignments.php" class="active"><span class="icon">📝</span> Assignments</a>
        <a href="grades.php"><span class="icon">📊</span> Grades</a>
        <a href="calendar.php"><span class="icon">📅</span> Calendar</a>
        <a href="messages.php"><span class="icon">📨</span> Messages</a>
        <a href="settings.php"><span class="icon">⚙️</span> Settings</a>
    </nav>
    <div id="root" style="flex:1;"></div>
</div>
<div id="mode-icon" onclick="toggleMode()">🌙</div>
<script>
function toggleMode(){ document.body.classList.toggle('light-mode'); document.getElementById('mode-icon').textContent = document.body.classList.contains('light-mode') ? '☀️' : '🌙'; }
</script>
<script type="text/babel">
const { useState, useEffect } = React;

const COURSES = ["Computer Science 101","Mathematics II","Web Development","Data Structures","Artificial Intelligence","Database Systems","Operating Systems","Computer Networks"];
const TYPES = ["Assignment","Exam","Project"];
const DAYS_OPTIONS = Array.from({length:30},(_,i)=>i+1);
const COMPLETED_OPTIONS = Array.from({length:9},(_,i)=>i);

function AssignmentsPage() {
  const [assignments, setAssignments] = useState([]);
  const [course, setCourse] = useState(COURSES[0]);
  const [type, setType] = useState(TYPES[0]);
  const [days, setDays] = useState(1);
  const [completed, setCompleted] = useState(0);

  useEffect(() => { loadAssignments(); loadCompleted(); }, []);

  async function loadAssignments() {
    try {
      const res = await fetch('assignments_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'action=fetch' });
      const data = await res.json();
      if(Array.isArray(data)) setAssignments(data);
    } catch(e) { console.error(e); }
  }

  async function loadCompleted() {
    try {
      const res = await fetch('assignments_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'action=get_completed' });
      const data = await res.json();
      setCompleted(parseInt(data.completed) || 0);
    } catch(e) { console.error(e); }
  }

  async function addAssignment() {
    await fetch('assignments_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=add&course=${encodeURIComponent(course)}&type=${encodeURIComponent(type)}&days=${days}` });
    loadAssignments();
  }

  async function deleteAssignment(id) {
    await fetch('assignments_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=delete&id=${id}` });
    loadAssignments();
  }

  async function updateCompleted(val) {
    const c = parseInt(val);
    setCompleted(c);
    await fetch('assignments_action.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=update_completed&completed=${c}` });
    loadCompleted();
  }

  const perc = Math.round((completed/8)*100);

  return (
    <main className="main">
      <div className="card">
        <h3>Upcoming Assignments</h3>
        <div className="form-labels">
          <span style={{flex:2}}>Course</span>
          <span style={{flex:1}}>Type</span>
          <span style={{flex:1}}>Due in</span>
        </div>
        <div style={{display:'flex', gap:'10px', alignItems:'center', marginBottom:'10px'}}>
          <select style={{flex:2}} value={course} onChange={e=>setCourse(e.target.value)}>
            {COURSES.map(c=><option key={c} value={c}>{c}</option>)}
          </select>
          <select style={{flex:1}} value={type} onChange={e=>setType(e.target.value)}>
            {TYPES.map(t=><option key={t} value={t}>{t}</option>)}
          </select>
          <select style={{flex:1}} value={days} onChange={e=>setDays(e.target.value)}>
            {DAYS_OPTIONS.map(d=><option key={d} value={d}>{d}</option>)}
          </select>
          <button onClick={addAssignment}>Add</button>
        </div>
        <ul className="assignment-list">
          {assignments.length === 0
            ? <li>No upcoming assignments</li>
            : assignments.map(a=>(
              <li key={a.id}>
                <span>{a.course} – {a.type} – due in {a.due_days} days</span>
                <button className="delete-btn" onClick={()=>deleteAssignment(a.id)}>❌</button>
              </li>
            ))
          }
        </ul>
      </div>

      <div className="card">
        <h3>Completed Assignments</h3>
        <p>{completed} of 8 assignments completed ({perc}%)</p>
        <div className="progress-container">
          <div className="progress-bar" style={{width: perc+'%'}}></div>
        </div>
        <div style={{marginTop:'10px', display:'flex', gap:'10px', alignItems:'center'}}>
          <select value={completed} onChange={e=>updateCompleted(e.target.value)}>
            {COMPLETED_OPTIONS.map(n=><option key={n} value={n}>{n}</option>)}
          </select>
          <button onClick={()=>updateCompleted(completed)}>Update Completed</button>
        </div>
      </div>
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<AssignmentsPage />);
</script>
</body>
</html>
